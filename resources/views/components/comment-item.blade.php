<div class="comment-item" data-comment-id="{{ $comment->id }}">
    <div class="comment-user">
        <i class="fa-solid fa-user"></i>
        <div>
            <p class="comment-name">{{ $comment->user->name }}</p>
            <p class="comment-time">{{ $comment->created_at->diffForHumans() }}</p>
        </div>
    </div>

    <p class="comment-text">{{ $comment->content }}</p>

    <div class="comment-actions">
        <button class="reply-btn" data-comment-id="{{ $comment->id }}">
            <i class="fa-solid fa-reply"></i> Reply
        </button>
        @auth
            @if(auth()->id() === $comment->user_id || auth()->user()->is_admin)
                <button class="delete-comment" data-comment-id="{{ $comment->id }}">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
            @endif
        @endauth
    </div>

    <!-- Reply Form (Hidden by default) -->
    <div id="reply-form-{{ $comment->id }}" class="reply-form">
        <textarea placeholder="Write a reply..." rows="2"></textarea>
        <div class="reply-actions">
            <button class="submit-reply btn btn-primary btn-sm" data-comment-id="{{ $comment->id }}">
                Post Reply
            </button>
            <button class="cancel-reply btn btn-outline-secondary btn-sm" data-comment-id="{{ $comment->id }}">
                Cancel
            </button>
        </div>
    </div>

    <!-- Replies -->
    @if($comment->replies->count() > 0)
        <div id="replies-{{ $comment->id }}" class="replies-container ml-5 mt-3 border-l-2 border-gray-200 pl-4">
            @foreach($comment->replies as $reply)
                @include('components.comment-item', ['comment' => $reply])
            @endforeach
        </div>
    @endif
</div>
