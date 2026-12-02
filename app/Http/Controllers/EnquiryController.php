<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\EnquiryRequest;
use App\Services\EnquiryService;
use App\Models\Enquiry;
use App\Models\Page;
use App\Support\AdminFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class EnquiryController extends Controller
{
    protected $service;

    /** slug => name of the page-builder pages, loaded once per request */
    private $pageNames = null;

    public function __construct(EnquiryService $service)
    {
        $this->service = $service;
    }

    public function store(EnquiryRequest $request)
    {
        // Spam gets the normal success answer (nothing saved or mailed), so
        // bots can't tell they were blocked. See EnquiryService::spamReason().
        if ($reason = $this->service->spamReason()) {
            Log::info("Enquiry blocked: {$reason}", ['email' => $request->input('email'), 'ip' => $request->ip()]);
            return ApiResponse::success('Enquiry submitted successfully.', null, 201);
        }

        try {

            $enquiry = $this->service->create($request->validated());
            $this->service->notify($enquiry);

            return ApiResponse::success(
                'Enquiry submitted successfully.',
                $enquiry,
                201
            );

        } catch (Exception $e) {

            return ApiResponse::error(
                'Failed to submit enquiry. Please try again.',
                config('app.debug') ? $e->getMessage() : null,
                500
            );
        }
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Enquiry::select('*')
                ->when($request->filled('form'), fn ($q) => $q->where('source_form', $request->input('form')))
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')));

            AdminFilter::applyDateRange($data, $request);
            $data->orderBy('id', 'desc');

            // Counts for the stat cards (all enquiries, not just the visible page)
            $stats = Enquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('full_name', function($row){
                    return $row->name;
                })
                ->addColumn('product_name', function($row){
                    return $row->service;
                })
                ->addColumn('phone', function($row){
                    return ($row->dial_code ? $row->dial_code . ' ' : '') . $row->mobile;
                })
                ->addColumn('url', function($row){
                    return $row->url ?? 'NA';
                })
                ->addColumn('source', function($row){
                    return [
                        'form' => $row->source_form ?? 'Unknown Form',
                        'url'  => $row->source_url,
                    ];
                })
                // Which page the enquiry came from: the page builder's name when it is one of its pages
                ->addColumn('page', function ($row) {
                    return $this->pageInfo($row->source_url);
                })
                ->addColumn('ip', function ($row) {
                    return $row->ip_address;
                })
                // Search the real columns behind the computed ones
                ->filterColumn('full_name', fn ($q, $kw) => $q->where('name', 'like', "%{$kw}%"))
                ->filterColumn('product_name', fn ($q, $kw) => $q->where('service', 'like', "%{$kw}%"))
                ->filterColumn('phone', fn ($q, $kw) => $q->where('mobile', 'like', '%' . preg_replace('/\D/', '', $kw) . '%'))
                ->filterColumn('page', fn ($q, $kw) => $q->where('source_url', 'like', "%{$kw}%"))
                ->filterColumn('ip', fn ($q, $kw) => $q->where('ip_address', 'like', "%{$kw}%"))
                ->filterColumn('source', fn ($q, $kw) => $q->where('source_form', 'like', "%{$kw}%"))
                ->with('stats', [
                    'total' => (int) $stats->sum(),
                    'pending' => (int) ($stats['pending'] ?? 0),
                    'in-progress' => (int) ($stats['in-progress'] ?? 0),
                    'completed' => (int) ($stats['completed'] ?? 0),
                ])
                ->addColumn('actions', function($row){
                    $viewBtn = '<button type="button" data-id="'.$row->id.'" class="at-icon-btn at-icon-btn--view viewBtn" title="View Enquiry">
                        <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>';

                    $statusSelect = '<select class="form-select form-select-sm statusChange" data-id="'.$row->id.'">
                        <option value="pending" '.($row->status == 'pending' ? 'selected' : '').'>Pending</option>
                        <option value="in-progress" '.($row->status == 'in-progress' ? 'selected' : '').'>In Progress</option>
                        <option value="completed" '.($row->status == 'completed' ? 'selected' : '').'>Completed</option>
                    </select>';
                    return '<div class="at-actions">'.$viewBtn . $statusSelect.'</div>';
                })
                ->editColumn('created_at', function($row){
                    return $row->created_at->format('Y-m-d H:i');
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        // Every form that has sent an enquiry, for the "All forms" filter
        $forms = Enquiry::whereNotNull('source_form')->distinct()->orderBy('source_form')->pluck('source_form');

        return view('admin.modules.Enquiry.list', compact('forms'));
    }

    /**
     * Page an enquiry was sent from: ['name' => page-builder page name or null,
     * 'path' => "/seo/link-building", 'url' => full URL]. Pages are matched by
     * slug the same way SiteController finds them ("x.html" = "x").
     */
    private function pageInfo(?string $url): array
    {
        if (! $url) {
            return ['name' => null, 'path' => null, 'url' => null];
        }

        $pages = $this->pageNames ??= Page::pluck('name', 'slug');

        $path = (string) (parse_url($url, PHP_URL_PATH) ?? '');
        $base = trim(request()->getBaseUrl(), '/'); // app installed in a sub-folder
        $slug = trim(rawurldecode($path), '/');
        if ($base !== '' && str_starts_with($slug, $base . '/')) {
            $slug = substr($slug, strlen($base) + 1);
        }

        $name = null;
        if ($slug === '' || preg_match('#^index\.html?$#i', $slug)) {
            $name = 'Home';
        } else {
            foreach ([$slug, preg_replace('/\.html?$/i', '', $slug), preg_replace('#/?index\.html?$#i', '', $slug)] as $candidate) {
                if ($candidate !== '' && isset($pages[$candidate])) {
                    $name = $pages[$candidate];
                    break;
                }
            }
        }

        return ['name' => $name, 'path' => $path !== '' ? $path : '/', 'url' => $url];
    }

    public function show($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        return response()->json([
            'full_name' => $enquiry->name,
            'email' => $enquiry->email,
            'phone' => ($enquiry->dial_code ? $enquiry->dial_code . ' ' : '') . $enquiry->mobile,
            'product' => ['name' => $enquiry->service],
            'url' => $enquiry->url ?? 'NA',
            'message' => $enquiry->requirement,
            'status' => $enquiry->status,
            'source_form' => $enquiry->source_form ?? 'Unknown Form',
            'source_url' => $enquiry->source_url ?? 'NA',
            'page' => $this->pageInfo($enquiry->source_url),
            'ip_address' => $enquiry->ip_address ?? 'NA',
            'user_agent' => $enquiry->user_agent,
            'created_at' => $enquiry->created_at?->format('d M Y, h:i A'),
            'extra_data' => $enquiry->visibleExtraData(),
            'resume_url' => $enquiry->resumePath() ? route('enquiries.resume', $enquiry->id) : null,
        ]);
    }

    /** Download the resume of a job application (stored on the private "local" disk) */
    public function resume($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $path = $enquiry->resumePath();
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $name = 'Resume - ' . preg_replace('/[^\w\- ]+/u', '', $enquiry->name) . '.' . pathinfo($path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download($path, $name);
    }

    public function updateStatus(Request $request, $id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->status = $request->status;
        $enquiry->save();

        return response()->json(['message' => 'Status updated successfully']);
    }
}