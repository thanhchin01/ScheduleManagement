@extends('layouts.user')
@section('title', 'Chat — SportBook')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 h-[calc(100vh-4rem)] flex gap-4">

    {{-- ===== CONVERSATION LIST ===== --}}
    <div class="w-80 flex-shrink-0 card flex flex-col overflow-hidden">
        {{-- Header --}}
        <div class="p-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800 mb-3">Tin nhắn</h2>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" placeholder="Tìm cuộc trò chuyện..." class="form-input pl-8 py-2 text-sm">
            </div>
        </div>

        {{-- Tabs --}}
        <div class="flex border-b border-slate-100">
            <button class="flex-1 py-2.5 text-xs font-semibold text-green-600 border-b-2 border-green-600">Tất cả</button>
            <button class="flex-1 py-2.5 text-xs font-medium text-slate-500 hover:text-slate-700">Trận đấu</button>
            <button class="flex-1 py-2.5 text-xs font-medium text-slate-500 hover:text-slate-700">Cá nhân</button>
        </div>

        {{-- Conversation list --}}
        <div class="flex-1 overflow-y-auto divide-y divide-slate-50">
            @foreach([
                ['Nhóm: Trận đá ngày 30/4','Hùng: Ok anh, 19h nhé!','19:32','3','MATCH',true],
                ['Nguyễn Văn Minh','Cho mình hỏi sân còn chỗ không?','18:15','1','DM',false],
                ['Nhóm: Cầu lông Thứ 6','Đủ người rồi, khởi động nào!','17:00','0','MATCH',false],
                ['Trần Thị Lan','Cảm ơn bạn nhiều nhé!','Hôm qua','0','DM',false],
            ] as [$name,$preview,$time,$unread,$type,$active])
                <div class="flex items-center gap-3 p-4 cursor-pointer hover:bg-slate-50 {{ $active ? 'bg-green-50' : '' }} transition-colors">
                    <div class="relative flex-shrink-0">
                        <div class="w-11 h-11 {{ $type === 'MATCH' ? 'bg-green-600' : 'bg-blue-500' }} rounded-full flex items-center justify-center text-white font-bold text-sm">
                            {{ $type === 'MATCH' ? '⚽' : $name[0] }}
                        </div>
                        @if($unread > 0)
                            <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $unread }}</span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-0.5">
                            <span class="font-semibold text-sm text-slate-800 truncate">{{ $name }}</span>
                            <span class="text-xs text-slate-400 flex-shrink-0 ml-2">{{ $time }}</span>
                        </div>
                        <p class="text-xs text-slate-500 truncate">{{ $preview }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ===== CHAT WINDOW ===== --}}
    <div class="flex-1 card flex flex-col overflow-hidden">
        {{-- Chat header --}}
        <div class="flex items-center gap-3 p-4 border-b border-slate-100">
            <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">⚽</div>
            <div>
                <div class="font-semibold text-slate-800">Nhóm: Trận đá ngày 30/4</div>
                <div class="text-xs text-slate-500">4 thành viên • Sân Kim Hoa, Quận 1</div>
            </div>
            <div class="ml-auto flex items-center gap-2">
                <button class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" title="Thông tin nhóm">
                    <i class="fa-solid fa-circle-info"></i>
                </button>
            </div>
        </div>

        {{-- Messages --}}
        <div class="flex-1 overflow-y-auto p-4 space-y-4" id="messageArea">

            {{-- Date divider --}}
            <div class="flex items-center gap-3">
                <div class="flex-1 h-px bg-slate-100"></div>
                <span class="text-xs text-slate-400 bg-white px-2">Hôm nay, 27/04</span>
                <div class="flex-1 h-px bg-slate-100"></div>
            </div>

            {{-- System message --}}
            <div class="text-center">
                <span class="text-xs text-slate-400 bg-slate-100 px-3 py-1 rounded-full">Minh Tuấn đã tham gia nhóm</span>
            </div>

            {{-- Received --}}
            <div class="flex items-end gap-2 max-w-[75%]">
                <div class="w-7 h-7 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">H</div>
                <div>
                    <div class="text-xs text-slate-500 mb-1">Hùng</div>
                    <div class="chat-bubble-received">Mọi người ơi, chiều mai chắc chắn đi không? Mình cần confirm sân trước 5 giờ chiều nhé 🙏</div>
                    <div class="text-[10px] text-slate-400 mt-1">19:15</div>
                </div>
            </div>

            {{-- Sent --}}
            <div class="flex flex-col items-end max-w-[75%] ml-auto">
                <div class="chat-bubble-sent">Anh tính đi nhé! Mình có thêm 1 người nữa nha 💪</div>
                <div class="text-[10px] text-slate-400 mt-1">19:20</div>
            </div>

            {{-- Received --}}
            <div class="flex items-end gap-2 max-w-[75%]">
                <div class="w-7 h-7 bg-amber-500 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">M</div>
                <div>
                    <div class="text-xs text-slate-500 mb-1">Minh</div>
                    <div class="chat-bubble-received">Ok anh, 19h nhé! Mình đặt sân 2h luôn cho chắc!</div>
                    <div class="text-[10px] text-slate-400 mt-1">19:32</div>
                </div>
            </div>

            {{-- Image message --}}
            <div class="flex items-end gap-2 max-w-[75%]">
                <div class="w-7 h-7 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">H</div>
                <div>
                    <div class="text-xs text-slate-500 mb-1">Hùng</div>
                    <img src="https://images.unsplash.com/photo-1556056504-5c7696c4c28d?w=250&h=180&fit=crop" class="rounded-2xl rounded-tl-sm max-w-[200px]" alt="Ảnh sân">
                    <div class="text-[10px] text-slate-400 mt-1">19:35</div>
                </div>
            </div>

        </div>

        {{-- Message Input --}}
        <div class="p-4 border-t border-slate-100">
            <div class="flex items-center gap-2">
                <button class="p-2.5 text-slate-400 hover:text-green-600 transition-colors" title="Đính kèm ảnh">
                    <i class="fa-solid fa-image text-lg"></i>
                </button>
                <div class="flex-1 flex items-center gap-2 bg-slate-100 rounded-xl px-4 py-2.5">
                    <input type="text" placeholder="Nhập tin nhắn..." id="messageInput"
                           class="flex-1 bg-transparent text-sm outline-none text-slate-800 placeholder:text-slate-400">
                    <button class="text-slate-400 hover:text-amber-500 transition-colors">
                        <i class="fa-regular fa-face-smile"></i>
                    </button>
                </div>
                <button type="button" data-chat-send class="w-10 h-10 bg-green-600 text-white rounded-xl flex items-center justify-center hover:bg-green-700 transition-colors flex-shrink-0">
                    <i class="fa-solid fa-paper-plane text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
