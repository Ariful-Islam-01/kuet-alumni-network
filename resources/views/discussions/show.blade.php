{{-- Discussion Details Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Discussion Details') }}
        </h2>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .details-container {
            max-width: 850px;
            margin: 0 auto;
        }
        .main-discussion-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }
        .reply-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            margin-bottom: 1rem;
        }
        .post-body {
            font-size: 1.05rem;
            line-height: 1.7;
            color: #334155;
            white-space: pre-wrap;
        }
        .reply-body {
            font-size: 0.98rem;
            line-height: 1.6;
            color: #334155;
            white-space: pre-wrap;
        }
    </style>

    <div class="container py-5">
        <div class="details-container">

            {{-- Back to Discussions link --}}
            <div class="mb-4">
                <a href="{{ route('discussions.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-medium border-0 px-3 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('Back to Discussions') }}
                </a>
            </div>

            {{-- Success Alerts --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Main Topic Card --}}
            <div class="main-discussion-card p-4 p-md-5 mb-5">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill fw-semibold small mb-2 d-inline-block">{{ $discussion->category }}</span>
                        <h1 class="h3 fw-bold text-dark" style="line-height: 1.3;">
                            {{ $discussion->title }}
                        </h1>
                    </div>
                    <div>
                        @if($discussion->status === 'Open')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill">{{ __('Open') }}</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1.5 rounded-pill">{{ __('Closed') }}</span>
                        @endif
                    </div>
                </div>

                <div class="text-secondary small d-flex align-items-center gap-3 mb-4 pb-3 border-bottom" style="border-bottom: 1px solid #f1f5f9 !important;">
                    <div>
                        {{ __('Started by: ') }}
                        <span class="fw-semibold text-dark">{{ $discussion->user?->name ?: __('KUET Member') }}</span>
                    </div>
                    <div class="text-muted">|</div>
                    <div>
                        {{ $discussion->created_at->format('F d, Y \a\t h:i A') }}
                    </div>
                </div>

                <div class="post-body mb-2">
                    {!! nl2br(e($discussion->content)) !!}
                </div>
            </div>

            {{-- Replies Section --}}
            <h2 class="h5 fw-bold text-dark mb-4">{{ __('Replies') }} (<span id="replies-count">{{ $discussion->replies->count() }}</span>)</h2>

            <div id="replies-list-container" class="mb-5">
                @if($discussion->replies->isEmpty())
                    <div id="empty-replies-alert" class="alert alert-light text-center py-4 border rounded-4" role="alert">
                        <p class="text-muted mb-0 small">{{ __('No replies posted yet. Be the first to start the conversation!') }}</p>
                    </div>
                @else
                    @foreach ($discussion->replies as $reply)
                        <div class="reply-card p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2.5">
                                <div>
                                    <span class="fw-bold text-dark small">{{ $reply->user?->name ?: __('KUET Member') }}</span>
                                    <span class="mx-1 text-muted">•</span>
                                    <span class="text-secondary small">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>

                                {{-- Reply CRUD actions (only owner can modify) --}}
                                @if(auth()->check() && $reply->user_id === auth()->id())
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('replies.edit', $reply) }}" class="btn btn-sm btn-link text-primary p-0 text-decoration-none small fw-semibold">
                                            {{ __('Edit') }}
                                        </a>
                                        <form action="{{ route('replies.destroy', $reply) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this reply?') }}');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 text-decoration-none small fw-semibold">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            <div class="reply-body text-secondary">
                                {!! nl2br(e($reply->content)) !!}
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- Reply Submission Form --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="card-body p-4 bg-light">
                    <h3 class="h6 fw-bold text-dark mb-3">{{ __('Post a Reply') }}</h3>

                    <div id="reply-feedback-alert" class="d-none alert border-0 shadow-sm rounded-3 mb-3"></div>

                    @if(!auth()->check())
                        <div class="text-center py-3">
                            <p class="text-muted small mb-3">{{ __('You must be signed in to participate in this discussion.') }}</p>
                            <a href="{{ route('login') }}" class="btn btn-primary fw-semibold px-4" style="border-radius: 8px;">
                                {{ __('Sign In to Reply') }}
                            </a>
                        </div>
                    @elseif($discussion->status !== 'Open')
                        <div class="alert alert-warning border-0 rounded-3 mb-0 text-center py-3" role="alert">
                            <span class="small fw-semibold text-warning-emphasis">
                                {{ __('This topic has been closed. No further replies can be submitted.') }}
                            </span>
                        </div>
                    @else
                        <form action="{{ route('replies.store', $discussion) }}" method="POST" id="discussion-reply-form">
                            @csrf
                            <div class="mb-3">
                                <textarea name="content" id="reply-content" rows="4" class="form-control" placeholder="{{ __('Type your helpful reply here...') }}" required style="border-radius: 8px;"></textarea>
                                <div id="reply-validation-error" class="invalid-feedback d-none"></div>
                            </div>
                            <div class="text-end">
                                <button type="submit" id="submit-reply-btn" class="btn btn-primary px-4 py-2 fw-semibold" style="border-radius: 8px;">
                                    {{ __('Submit Reply') }}
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- Native Fetch API Discussion Reply Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const replyForm = document.getElementById('discussion-reply-form');
            if (replyForm) {
                replyForm.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const submitBtn = document.getElementById('submit-reply-btn');
                    const textarea = document.getElementById('reply-content');
                    const errorDiv = document.getElementById('reply-validation-error');
                    const feedbackAlert = document.getElementById('reply-feedback-alert');
                    const repliesContainer = document.getElementById('replies-list-container');
                    const emptyAlert = document.getElementById('empty-replies-alert');
                    const countSpan = document.getElementById('replies-count');

                    // Reset state
                    textarea.classList.remove('is-invalid');
                    errorDiv.classList.add('d-none');
                    errorDiv.textContent = '';
                    feedbackAlert.classList.add('d-none');
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Submitting...';

                    try {
                        const formData = new FormData(this);
                        const response = await fetch(this.action, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: formData
                        });

                        const res = await response.json();

                        if (response.ok && res.success) {
                            // Clear form
                            textarea.value = '';

                            // Remove empty alert if present
                            if (emptyAlert) {
                                emptyAlert.remove();
                            }

                            // Dynamic DOM update: Append new reply card
                            const replyData = res.data;
                            const newCard = document.createElement('div');
                            newCard.className = 'reply-card p-4';
                            newCard.innerHTML = `
                                <div class="d-flex justify-content-between align-items-start mb-2.5">
                                    <div>
                                        <span class="fw-bold text-dark small">${replyData.author_name}</span>
                                        <span class="mx-1 text-muted">•</span>
                                        <span class="text-secondary small">${replyData.created_at}</span>
                                    </div>
                                </div>
                                <div class="reply-body text-secondary">${replyData.content.replace(/\n/g, '<br>')}</div>
                            `;
                            repliesContainer.appendChild(newCard);

                            // Update count badge
                            if (countSpan) {
                                countSpan.textContent = parseInt(countSpan.textContent || '0') + 1;
                            }

                            // Show success message
                            feedbackAlert.className = 'alert alert-success border-0 shadow-sm rounded-3 mb-3';
                            feedbackAlert.textContent = res.message || 'Reply posted successfully.';
                            feedbackAlert.classList.remove('d-none');
                        } else if (response.status === 422 && res.errors) {
                            // Validation error
                            const firstErr = res.errors.content ? res.errors.content[0] : (res.message || 'Validation failed.');
                            textarea.classList.add('is-invalid');
                            errorDiv.textContent = firstErr;
                            errorDiv.classList.remove('d-none');
                        } else {
                            feedbackAlert.className = 'alert alert-danger border-0 shadow-sm rounded-3 mb-3';
                            feedbackAlert.textContent = res.message || 'Unable to post reply. Please try again.';
                            feedbackAlert.classList.remove('d-none');
                        }
                    } catch (err) {
                        feedbackAlert.className = 'alert alert-danger border-0 shadow-sm rounded-3 mb-3';
                        feedbackAlert.textContent = 'Unable to submit reply. Please try again.';
                        feedbackAlert.classList.remove('d-none');
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Submit Reply';
                    }
                });
            }
        });
    </script>
</x-app-layout>
