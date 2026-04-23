<?php
// Handle message submission (optional — can be left as is)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message']) && !empty($_POST['message'])) {
    include '../connection/dbconnection.php';

    $messageContent = $_POST['message'];
    $senderId = isset($_POST['senderId']) ? intval($_POST['senderId']) : 0;
    $receiverId = isset($_POST['receiverId']) ? intval($_POST['receiverId']) : 0;

    if ($messageContent && $senderId > 0 && $receiverId > 0) {
        $stmtInsert = $conn->prepare("INSERT INTO message (sender_id, receiver_id, message, datetime_sent) VALUES (?, ?, ?, NOW())");
        $stmtInsert->bind_param("iis", $senderId, $receiverId, $messageContent);
        $stmtInsert->execute();
    }
}
?>

<!-- ===========================
         CSS STYLES
=========================== -->
<style>
#message-widget {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    max-width: 350px;
    width: 100%;
}

#messaging-wrapper {
    overflow: hidden;
    transition: max-height 0.4s ease;
    max-height: 500px;
}

#messaging-wrapper.collapsed {
    max-height: 0;
}

#messaging {
    height: 500px;
    overflow-y: auto;
    padding-right: 0.25rem;
}

.rotate-180 {
    transform: rotate(180deg);
    transition: transform 0.3s ease;
}

.transition-transform {
    transition: transform 0.3s ease;
}

.no-messages {
    text-align: center;
    font-size: 1rem;
    color: #9CA3AF;
    padding: 20px;
    font-weight: 600;
}

.message-item {
    display: flex;
    align-items: flex-start;
    padding: 12px 0;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    position: relative;
}

.message-item:last-child {
    border-bottom: none;
}

.message-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 12px;
    object-fit: cover;
}

.message-content {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.message-author {
    font-weight: 600;
    margin-bottom: 4px;
    font-size: 1rem;
    color: #333;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.message-text {
    font-size: 0.875rem;
    color: #4B5563;
    margin-bottom: 4px;
}

.message-time {
    font-size: 0.75rem;
    color: #9CA3AF;
    margin-left: 10px;
    margin-top: 5px;
    position: absolute;
    bottom: 5px;
    right: 10px;
}

.message-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.message-header img {
    border-radius: 50%;
}

.message-header .title {
    font-size: 1rem;
    font-weight: 600;
}

.message-header button {
    background: transparent;
    border: none;
    cursor: pointer;
    font-size: 1.25rem;
    color: #6B7280;
}
</style>

<!-- ===========================
         HTML MARKUP
=========================== -->
<div id="message-widget">
    <div class="bg-white shadow-lg rounded-lg w-full p-4">
        <!-- Header -->
        <div class="message-header">
            <div class="flex items-center">
                <img alt="Bright Future Behavioral Center logo" class="h-10 w-10 mr-2" src="../images/static-resources/messaging.png" />
                <span class="title">Messaging</span>
            </div>
            <button class="text-gray-500 hover:text-gray-700" onclick="toggleMessaging()">
                <i class="fas fa-chevron-down transition-transform" id="arrow-icon"></i>
            </button>
        </div>

        <!-- Message list (collapsible) -->
        <div id="messaging-wrapper" class="collapsed">
            <div id="messaging"></div>
        </div>
    </div>
</div>

<!-- Chatbox Panel -->
<div id="chatbox-panel" class="fixed bottom-[20px] right-[375px] z-[9999] w-96 hidden">
    <!-- chatbox.php will load here -->
</div>

<!-- ===========================
         JAVASCRIPT LOGIC
=========================== -->
<script>
function toggleMessaging() {
    const wrapper = document.getElementById('messaging-wrapper');
    const arrowIcon = document.getElementById('arrow-icon');
    wrapper.classList.toggle('collapsed');
    arrowIcon.classList.toggle('rotate-180');
}

// Open chatbox dynamically
function showChatbox(messageId, centerName, logo, profileId, photo, firstName, lastName) {
    fetch(`../components/chatbox.php?id=${messageId}&center_name=${encodeURIComponent(centerName)}&logo=${encodeURIComponent(logo)}&profile_id=${encodeURIComponent(profileId)}&photo=${encodeURIComponent(photo)}&first_name=${encodeURIComponent(firstName)}&last_name=${encodeURIComponent(lastName)}`)
        .then(response => {
            if (!response.ok) throw new Error("Failed to load chatbox");
            return response.text();
        })
        .then(html => {
            const panel = document.getElementById('chatbox-panel');
            panel.innerHTML = html;
            panel.classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading chatbox:', error);
        });
}

function showChatboxInitial(messageId, centerName, logo, profileId, centerId,userId) {
    fetch(`../components/chatbox.php?id=${messageId}&center_name=${encodeURIComponent(centerName)}&logo=${encodeURIComponent(logo)}&profile_id=${encodeURIComponent(profileId)}&center_id=${encodeURIComponent(centerId)}&user_id=${encodeURIComponent(userId)}}`)
            .then(response => {
                if (!response.ok) throw new Error("Failed to load chatbox");
                return response.text();
            })
            .then(html => {
                const panel = document.getElementById('chatbox-panel');
                panel.innerHTML = html;
                panel.classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error loading chatbox:', error);
                alert('Failed to load chatbox.');
            });
    }

function closeChatbox() {
    const panel = document.getElementById('chatbox-panel');
    panel.classList.add('hidden');
    panel.innerHTML = '';
}

document.addEventListener('DOMContentLoaded', function () {
    fetchMessages();                // Initial load
    setInterval(fetchMessages, 2000); // 🔁 Live update every 2s

    // Make fetchMessages globally accessible (so chatbox can call it too)
    window.fetchMessagesList = fetchMessages;

    function fetchMessages() {
        fetch('../controller/fetch_message.php')
            .then(response => response.json())
            .then(messages => renderMessages(messages))
            .catch(error => console.error('Error loading messages:', error));
    }

    function renderMessages(messages) {
        const messagingContainer = document.getElementById('messaging');
        messagingContainer.innerHTML = '';

        if (!messages || messages.length === 0) {
            const noMessagesText = document.createElement('p');
            noMessagesText.classList.add('no-messages');
            noMessagesText.textContent = 'No messages yet.';
            messagingContainer.appendChild(noMessagesText);
            return;
        }

        messages.forEach(message => {
            const messageItem = document.createElement('div');
            messageItem.classList.add('message-item');
            messageItem.setAttribute(
                'onclick',
                `showChatbox(${message.message_id}, '${message.center_name}', '${message.logo}', '${message.profile_id}', '${message.photo}', '${message.first_name}', '${message.last_name}')`
            );

            const avatar = document.createElement('img');
            avatar.classList.add('message-avatar');

            if (message.profile_id == 3) {
                avatar.src = `${message.logo}`;
            } else if (message.profile_id == 2) {
                avatar.src = `${message.photo}`;
            } else {
                avatar.src = `../images/default-avatar.jpg`;
            }

            const content = document.createElement('div');
            content.classList.add('message-content');

            const author = document.createElement('p');
            author.classList.add('message-author');
            author.textContent = message.profile_id == 3
                ? message.center_name
                : `${message.first_name} ${message.last_name}`;
            content.appendChild(author);

            const text = document.createElement('p');
            text.classList.add('message-text');
            text.textContent = message.message;
            content.appendChild(text);

            const time = document.createElement('span');
            time.classList.add('message-time');
            time.textContent = new Date(message.datetime_sent).toLocaleTimeString([], {
                hour: '2-digit', minute: '2-digit'
            });

            messageItem.appendChild(avatar);
            messageItem.appendChild(content);
            messageItem.appendChild(time);
            messagingContainer.appendChild(messageItem);
        });
    }
});
</script>
