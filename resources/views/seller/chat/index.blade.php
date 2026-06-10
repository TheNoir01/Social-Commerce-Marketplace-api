@extends('layouts.app')

@section('title', 'Seller Chat')
@section('page_title', 'Chat')

@push('styles')
    <style>
        .chat-shell {
            height: calc(100vh - 170px);
            min-height: 560px;
        }

        .conversation-pane {
            border-right: 1px solid #e5e7eb;
            background: #fff;
            border-top-left-radius: 16px;
            border-bottom-left-radius: 16px;
        }

        .chat-pane {
            background: #f8fafc;
            border-top-right-radius: 16px;
            border-bottom-right-radius: 16px;
            display: flex;
            flex-direction: column;
        }

        .conversation-item {
            cursor: pointer;
            border: 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .conversation-item.active {
            background: #e8f0fe;
        }

        .messages-box {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
        }

        .chat-bubble {
            max-width: 75%;
            border-radius: 14px;
            padding: .6rem .75rem;
            margin-bottom: .5rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, .06);
        }

        .chat-bubble.me {
            margin-left: auto;
            background: #dbeafe;
        }

        .chat-bubble.other {
            margin-right: auto;
            background: #fff;
        }

        .chat-time {
            font-size: .75rem;
            color: #64748b;
        }

        @media (max-width: 991.98px) {
            .chat-shell {
                height: auto;
                min-height: auto;
            }

            .conversation-pane {
                border-right: 0;
                border-bottom: 1px solid #e5e7eb;
                border-top-right-radius: 16px;
                border-bottom-left-radius: 0;
            }

            .chat-pane {
                border-top-right-radius: 0;
                border-bottom-left-radius: 16px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="card card-modern overflow-hidden">
        <div class="chat-shell row g-0">
            <div class="col-12 col-lg-4 conversation-pane d-flex flex-column">
                <div class="p-3 border-bottom">
                    <h6 class="mb-2">Conversations</h6>
                    <div class="input-group input-group-sm">
                        <input type="number" class="form-control" id="receiverIdInput" placeholder="Masukkan User ID">
                        <button class="btn btn-primary" id="openConversationBtn" type="button">Open</button>
                    </div>
                    <div class="form-text">Masukkan user_id untuk mulai chat.</div>
                </div>

                <div id="conversationList" class="list-group list-group-flush flex-grow-1 overflow-auto"></div>
            </div>

            <div class="col-12 col-lg-8 chat-pane">
                <div class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0" id="chatTitle">Pilih conversation</h6>
                        <small class="text-secondary" id="chatSubtitle">Belum ada user dipilih</small>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary" id="reloadChatBtn" type="button">Reload</button>
                </div>

                <div id="chatError" class="alert alert-danger m-3 d-none" role="alert"></div>

                <div class="messages-box" id="messagesBox">
                    <div class="text-secondary text-center mt-5">Pilih conversation dari sisi kiri untuk melihat chat.</div>
                </div>

                <div class="p-3 border-top bg-white">
                    <form id="sendMessageForm" class="d-flex gap-2">
                        <input type="text" class="form-control" id="messageInput" placeholder="Tulis pesan..." maxlength="5000" required>
                        <button class="btn btn-primary" id="sendBtn" type="submit">Kirim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/seller-chat.js') }}"></script>
@endpush
