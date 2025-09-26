@extends('layouts.app')

@section('content')
    <main class="page_content">
        <section class="hero_payment_solutions">
            <div class="container-fluid">
                <div class="table-responsive">
                    <table class="table table-striped b-t b-light">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 20%;">Date & Time</th>
                                {{-- <th style="width: 15%;">Type</th> --}}
                                <th>Message</th>
                                <th style="width: 10%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($notifications->count())
                                @foreach ($notifications as $index => $notification)
                                    <tr>
                                        <td>{{ convertToAppTimezone($notification['created_at'], 'd M Y h:i A') }}</td>
                                        {{-- <td>
                                            @if ($notification['type'] === 'success')
                                                <span class="badge bg-success">Success</span>
                                            @elseif ($notification['type'] === 'warning')
                                                <span class="badge bg-warning text-dark">Warning</span>
                                            @elseif ($notification['type'] === 'error')
                                                <span class="badge bg-danger">Error</span>
                                            @else
                                                <span class="badge bg-info text-dark">Info</span>
                                            @endif
                                        </td> --}}
                                        <td>{{ \Illuminate\Support\Str::limit($notification['msg'], 50) }}</td>
                                        <td>
                                            <button class="badge bg-warning" data-bs-toggle="modal"
                                                data-bs-target="#viewModal{{ $index }}">
                                                View
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal -->
                                    <div class="modal fade" id="viewModal{{ $index }}" tabindex="-1"
                                        aria-labelledby="viewModalLabel{{ $index }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="viewModalLabel{{ $index }}">
                                                        Notification</h5>
                                                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button> --}}
                                                </div>
                                                <div class="modal-body">
                                                    {{ $notification['msg'] }}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="badge bg-info"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No notifications found
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    {{ $notifications->links() }}
                </div>
            </div>
        </section>
    </main>
@endsection
