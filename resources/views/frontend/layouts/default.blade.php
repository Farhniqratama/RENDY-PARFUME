<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title')</title>
    <meta name="keywords" content="parfum, ecommerce, toko parfum" />
    <meta name="description" content="Rendy Parfume online store">
    <meta name="author" content="Rendy Parfume">
    <link rel="icon" type="image/x-icon" href="{{ asset('looki') }}/assets/img/favicon.ico">
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('{{ asset('service-worker.js') }}')
                .then(() => console.log('Service Worker registered'))
                .catch((error) => console.log('Service Worker registration failed:', error));
        }
    </script>
    <link rel="stylesheet" href="{{ asset('looki') }}/assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="{{ asset('looki') }}/assets/css/ionicons.min.css">
    <link rel="stylesheet" href="{{ asset('looki') }}/assets/css/simple-line-icons.css">
    <link rel="stylesheet" href="{{ asset('looki') }}/assets/css/plugins/jquery-ui.min.css">
    <link rel="stylesheet" href="{{ asset('looki') }}/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('looki') }}/assets/css/plugins/plugins.css">
    <link rel="stylesheet" href="{{ asset('looki') }}/assets/css/style.min.css">
</head>

<body>
    @include('frontend.layouts.partials.navbar')

    @yield('content')

    @include('frontend.layouts.partials.footer')

    @if(!empty(session('auth_user')))
    <style>
        #chat-container {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 9999;
        }
        #chat-button {
            background: linear-gradient(135deg, #8a2be2, #9b59b6);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 24px;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(138, 43, 226, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        #chat-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(138, 43, 226, 0.4);
        }
        #chat-window {
            display: none;
            position: fixed;
            bottom: 90px;
            right: 25px;
            width: 340px;
            height: 480px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            z-index: 9999;
            flex-direction: column;
            overflow: hidden;
            animation: slideUp 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        #chat-header {
            background: linear-gradient(135deg, #8a2be2, #9b59b6);
            color: white;
            padding: 18px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 2;
        }
        #chat-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        #chat-close:hover {
            background: rgba(255, 255, 255, 0.4);
        }
        #chat-messages {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
            background: #fcfcfc;
        }
        #chat-messages::-webkit-scrollbar {
            width: 6px;
        }
        #chat-messages::-webkit-scrollbar-thumb {
            background: #e0e0e0;
            border-radius: 3px;
        }
        #chat-messages .sender {
            align-self: flex-end;
            background: linear-gradient(135deg, #8a2be2, #9b59b6);
            color: white;
            padding: 12px 16px;
            border-radius: 20px 20px 4px 20px;
            max-width: 85%;
            word-wrap: break-word;
            font-size: 14px;
            line-height: 1.5;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            animation: fadeIn 0.3s ease;
        }
        #chat-messages .receiver {
            align-self: flex-start;
            background: #ffffff;
            border: 1px solid #f0f0f0;
            color: #333;
            padding: 12px 16px;
            border-radius: 20px 20px 20px 4px;
            max-width: 85%;
            word-wrap: break-word;
            font-size: 14px;
            line-height: 1.5;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        #chat-form {
            display: flex;
            padding: 15px;
            background: #ffffff;
            border-top: 1px solid #f0f0f0;
            gap: 10px;
        }
        #chat-input {
            flex-grow: 1;
            padding: 12px 15px;
            border: 1px solid #e6e6e6;
            border-radius: 25px;
            outline: none;
            background: #f9f9f9;
            transition: border-color 0.3s ease, background 0.3s ease;
            font-size: 14px;
        }
        #chat-input:focus {
            border-color: #9b59b6;
            background: #ffffff;
        }
        #chat-send {
            background: linear-gradient(135deg, #8a2be2, #9b59b6);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 0 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(138, 43, 226, 0.2);
            transition: transform 0.3s ease;
        }
        #chat-send:hover {
            transform: scale(1.05);
        }
    </style>
    <div id="chat-container">
        <button id="chat-button">
            <i class="fas fa-comment-alt chat-icon"></i>
            <span class="chat-text">Chat</span>
        </button>
    </div>

    <!-- Chat Window -->
    <div id="chat-window">
        <div id="chat-header">
            <span>Admin</span>
            <button id="chat-close">&times;</button>
        </div>
        <div id="chat-messages"></div>
        <form id="chat-form">
            <input type="text" id="chat-input" placeholder="Type a message">
            <button type="submit" id="chat-send">Send</button>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const chatButton = document.getElementById('chat-button');
            const chatWindow = document.getElementById('chat-window');
            const chatClose = document.getElementById('chat-close');
            const chatForm = document.getElementById('chat-form');
            const chatInput = document.getElementById('chat-input');
            const chatMessages = document.getElementById('chat-messages');
    
            let isDragging = false;
            let startX, startY, initialX, initialY;
    
            // Open Chat Window
            chatButton.addEventListener('click', () => {
                chatWindow.style.display = 'flex';
            });
    
            // Close Chat Window
            chatClose.addEventListener('click', () => {
                chatWindow.style.display = 'none';
            });
    
            // Fetch Messages
            async function loadMessages() {
                try {
                    const response = await fetch('/messages');
                    const messages = await response.json();
                    chatMessages.innerHTML = '';
    
                    messages.forEach(msg => {
                        const messageElement = document.createElement('div');
                        messageElement.classList.add(msg.chat_sender ? 'sender' : 'receiver');
                        messageElement.textContent = msg.chat_sender ?? msg.chat_receiver;
                        chatMessages.appendChild(messageElement);
                    });
    
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                } catch (error) {
                    console.error('Error loading messages:', error);
                }
            }
    
            // Send Message
            chatForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const message = chatInput.value.trim();
    
                if (message === '') return;
    
                try {
                    const response = await fetch('/send-messages', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ message }),
                    });
    
                    if (!response.ok) {
                        console.error('Error sending message:', await response.text());
                        return;
                    }
    
                    chatInput.value = '';
                    loadMessages();
                } catch (error) {
                    console.error('Error sending message:', error);
                }
            });
    
            // Refresh Messages Every 3 Seconds
            setInterval(loadMessages, 3000);
            loadMessages();
    
            // Make Chat Button Draggable & Snap to Side
            function makeButtonDraggable(button) {
                function startDrag(e) {
                    isDragging = true;
                    startX = e.type.includes("mouse") ? e.clientX : e.touches[0].clientX;
                    startY = e.type.includes("mouse") ? e.clientY : e.touches[0].clientY;
                    const rect = button.getBoundingClientRect();
                    initialX = rect.left;
                    initialY = rect.top;
    
                    document.addEventListener("mousemove", moveButton);
                    document.addEventListener("mouseup", stopDrag);
                    document.addEventListener("touchmove", moveButton, { passive: false });
                    document.addEventListener("touchend", stopDrag);
                }
    
                function moveButton(e) {
                    if (!isDragging) return;
                    e.preventDefault();
    
                    let currentX = e.type.includes("mouse") ? e.clientX : e.touches[0].clientX;
                    let currentY = e.type.includes("mouse") ? e.clientY : e.touches[0].clientY;
    
                    let newX = initialX + (currentX - startX);
                    let newY = initialY + (currentY - startY);
    
                    // Ensure the button stays within the viewport
                    newX = Math.max(0, Math.min(newX, window.innerWidth - button.offsetWidth));
                    newY = Math.max(0, Math.min(newY, window.innerHeight - button.offsetHeight));
    
                    button.style.position = "fixed";
                    button.style.left = `${newX}px`;
                    button.style.top = `${newY}px`;
                }
    
                function stopDrag() {
                    if (!isDragging) return;
                    isDragging = false;
                    document.removeEventListener("mousemove", moveButton);
                    document.removeEventListener("mouseup", stopDrag);
                    document.removeEventListener("touchmove", moveButton);
                    document.removeEventListener("touchend", stopDrag);
    
                    // Snap the button to the closest side (left or right)
                    const buttonRect = button.getBoundingClientRect();
                    const middleX = window.innerWidth / 2;
                    let finalX = buttonRect.left < middleX ? 10 : window.innerWidth - button.offsetWidth - 10; // Snap left or right
    
                    button.style.left = `${finalX}px`;
                    button.style.transition = "left 0.2s ease-out"; // Smooth transition
                    setTimeout(() => {
                        button.style.transition = ""; // Reset transition
                    }, 200);
                }
    
                button.addEventListener("mousedown", startDrag);
                button.addEventListener("touchstart", startDrag, { passive: true });
            }
    
            // Enable Draggable Chat Button with Auto-Snap
            makeButtonDraggable(chatButton);
        });
    </script>
    @endif
    <script src="{{ asset('looki') }}/assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('looki') }}/assets/js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <script src="{{ asset('looki') }}/assets/js/vendor/modernizr-3.7.1.min.js"></script>
    <script src="{{ asset('looki') }}/assets/js/plugins/jquery-ui.min.js"></script>
    <script src="{{ asset('looki') }}/assets/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('looki') }}/assets/js/plugins/plugins.js"></script>
    <script src="{{ asset('looki') }}/assets/js/plugins/ajax-contact.js"></script>
    <script src="{{ asset('looki') }}/assets/js/main.js"></script>
</body>

</html>
