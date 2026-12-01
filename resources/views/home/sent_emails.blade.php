
@include('home.header')
 
 <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="content-wrapper">


<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Sent Emails</h3>
        @if($emails->total() > 0)
        <form action="{{ route('sent-emails.clear') }}" method="POST"
              onsubmit="return confirm('Delete all sent emails?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash3"></i> Clear All
            </button>
        </form>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>To</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Sent At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($emails as $email)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $email->to }}</td>
                        <td>{{ $email->subject }}</td>
                        <td>{{ Str::limit($email->message, 50) }}</td>
                        <td>{{ $email->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-end">
                            <form action="{{ route('sent-emails.destroy', $email) }}" method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this sent email?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No emails sent yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $emails->links() }} {{-- Pagination --}}
        </div>
    </div>
</div>

   </div>
    </main>

</div>


@include('home.footer')
