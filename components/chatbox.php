<?php
// Connect to your DB
include '../connection/dbconnection.php';

// Sanitize input
$messageId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$centerName = isset($_GET['center_name']) ? $_GET['center_name'] : 'Unknown Center';
$logo = isset($_GET['logo']) ? $_GET['logo'] : 'default-logo.jpg'; // Default if no logo provided
$profileId = isset($_GET['profile_id']) ? $_GET['profile_id'] : 'Unknown Profile';
$photo = isset($_GET['photo']) ? $_GET['photo'] : 'default-photo.jpg'; // Default if no photo provided
$firstName = isset($_GET['first_name']) ? $_GET['first_name'] : 'Unknown First Name';
$lastName = isset($_GET['last_name']) ? $_GET['last_name'] : 'Unknown Last Name';

$centerId= isset($_GET['center_id']) ? $_GET['center_id'] : 'Unknown CenterId';

$receiverId = isset($_GET['user_id']) ? $_GET['user_id'] : 'Unknown userId'; //to fix baligtad sa sender



$stmt = $conn->prepare("SELECT * FROM user WHERE center_id = ? LIMIT 1");
$stmt->bind_param("i", $centerId);
$stmt->execute();

$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
     $senderId = $user['id'];//to fix baligtad sa receiver
} 







// Initialize variables for full name and avatar
$fullName = '';
$avatar = '';

// Determine avatar and full name based on profileId
if ($profileId == 3) {
    // If profile_id is 3, assign the center name as the full name
    $fullName = $centerName;
    // Assign the logo as avatar for profile_id 3
    $avatar = $logo;
} elseif ($profileId == 2) {
    // If profile_id is 2, assign the first name and last name as the full name
    $fullName = $firstName . ' ' . $lastName;
    // Assign the photo as avatar for profile_id 2
    $avatar = $photo;
} else {
    // Default case, could be an error or fallback avatar
    $fullName = $firstName . ' ' . $lastName; // Default full name
    $avatar = 'default-avatar.jpg'; // Default avatar
}
// Use $avatar for further processing (e.g., displaying the avatar image)
// echo "Avatar: " . $avatar;


$messages = [];
$allMessages = []; // Array to store both sender and receiver messages

// Check if messageId is valid
if ($messageId > 0 ) {
    // First query to get the message by ID
    $stmt = $conn->prepare("SELECT * FROM message WHERE id = ?");
    $stmt->bind_param("i", $messageId);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = $result->fetch_all(MYSQLI_ASSOC);

    // If message exists, fetch receiverId and senderId, and display user details
    if (count($messages) > 0) {
        // Get receiverId and senderId from the first message
        $receiverId = $messages[0]['receiver_id'];
        $senderId = $messages[0]['sender_id'];

        // Fetch the receiver's details from the user table
        $stmtUser = $conn->prepare("SELECT id, last_name, first_name, middle_name, profile_id, is_active, 
                                    date_of_birth, address_id, username, password, mobile_number, email, center_Id, 
                                    gender, reset_token_hash, reset_token_expires_at, photo
                                    FROM user WHERE id = ?");
        $stmtUser->bind_param("i",   $senderId );
        $stmtUser->execute();
        $resultUser = $stmtUser->get_result();

        // Check if user data exists for the receiverId
        if ($resultUser->num_rows > 0) {
            $userDetails = $resultUser->fetch_assoc();

            // Check if the profile_id is 1
            if ($userDetails['profile_id'] == 3){
                // Execute the query to get the center details
                $stmtCenter = $conn->prepare("SELECT id, center_name, logo, address_id, description, contact_number
                                              FROM center WHERE id = ?");
                $stmtCenter->bind_param("i", $userDetails['center_Id']);
                $stmtCenter->execute();
                $resultCenter = $stmtCenter->get_result();

                // Check if center data exists
                if ($resultCenter->num_rows > 0) {
                    $centerDetails = $resultCenter->fetch_assoc();
                    // Display center details
                    // echo "Center Name: " . $centerDetails['center_name'] . "<br>";
                    // echo "Logo: " . $centerDetails['logo'] . "<br>";
                    // echo "Description: " . $centerDetails['description'] . "<br>";
                    // echo "Is Approved: " . ($centerDetails['isApproved'] ? 'Yes' : 'No') . "<br>";
                    // echo "Contact Number: " . $centerDetails['contact_number'] . "<br>";
                    // Display other center details as needed
                } else {
                    echo "No center found with ID: " . $userDetails['center_Id'] . "<br>";
                }
            }

            // Display user details
            // echo "User ID: " . $userDetails['id'] . "<br>";
            // echo "Name: " . $userDetails['first_name'] . " " . $userDetails['last_name'] . "<br>";
            // echo "Email: " . $userDetails['email'] . "<br>";
            // echo "Mobile: " . $userDetails['mobile_number'] . "<br>";
            
                    
            // echo "Mobile: " . $userDetails['profile_id'];
            // Display other user details as needed

        } else {
            echo "No user found with ID: " . $receiverId . "<br>";
        }

        // Debug: Display senderId
        // echo "Sender ID: " . $senderId . "<br>";

        // Fetch messages between the sender and receiver
        $stmt2 = $conn->prepare("SELECT * FROM message 
                                 WHERE (receiver_id = ? AND sender_id = ?) 
                                 OR (receiver_id = ? AND sender_id = ?) 
                                 ORDER BY datetime_sent ASC");
        $stmt2->bind_param("iiii", $receiverId, $senderId, $senderId, $receiverId);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        $receiverMessages = $result2->fetch_all(MYSQLI_ASSOC);

    } else {
        echo "No messages found for message ID: " . $messageId . "<br>";
    }
}
else if($messageId ==  0){ //inital message chatbox




}
?>



<div class="bg-white shadow-lg rounded-lg w-full p-4 pt-4 pb-2">
    <!-- Header -->
    <div class="flex items-center justify-between mb-4">
      <div class="flex items-center">
    <img alt="User" class="h-10 w-10 rounded-full mr-2" src="<?= $avatar ?>" />
    <span class="font-semibold">
       <?= htmlspecialchars($fullName) ?>
    </span>
</div>
        <button onclick="closeChatbox()" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-times"></i>
        </button>
    </div>

<div id="chat-messages" class="overflow-y-auto max-h-64 mb-4 pr-1">
    <?php if (!empty($receiverMessages)): ?>
        <?php 
        // Loop through the messages from receiverMessages array
        foreach ($receiverMessages as $msg): 
            // Check if the current message is from the receiver or sender and display accordingly
            if ($msg['receiver_id'] == $receiverId): ?>
                <!-- Receiver's Message (white background) -->
                <div class="flex items-start mb-4">
                    <img src="<?= $avatar ?>"  class="h-10 w-10 rounded-full mr-2" />
                    <div>
                        <div class="bg-gray-100 p-2 rounded-lg">
                            <p class="text-sm"><?= htmlspecialchars($msg['message']) ?></p>
                        </div>
                        <span class="text-xs text-gray-500">
                            <?= date('h:i A', strtotime($msg['datetime_sent'])) ?>
                        </span>
                    </div>
                </div>
            <?php else: ?>
                <!-- Sender's Message (blue background) -->
                <div class="flex items-start mb-4 justify-end">
                    <div>
                        <div class="bg-blue-500 p-2 rounded-lg text-white">
                            <p class="text-sm"><?= htmlspecialchars($msg['message']) ?></p>
                        </div>
                        <span class="text-xs text-gray-200">
                            <?= date('h:i A', strtotime($msg['datetime_sent'])) ?>
                        </span>
                    </div>

                    <?php

                    $userprofileId = null; // initialize before any database logic
                    $centerIddd = null;
                    $guardianphotooo = null;
                    $LogotoRender = null;

                    // get sender logo
                    $stmt1 = $conn->prepare("SELECT * FROM user WHERE Id = ? LIMIT 1");
                    $stmt1->bind_param("i", $receiverId); // balikttad receiverId is yung senderId
                    $stmt1->execute();

                    $result1 = $stmt1->get_result();
                    if ($user1 = $result1->fetch_assoc()) {
                        $userprofileId = $user1['profile_id']; // correct field
                        $centerIddd = $user1['center_Id']; // correct field
                        $guardianphotooo = $user1['photo']; // correct field
                    } 

                    if ($userprofileId == 3) { // center
                        $stmt2 = $conn->prepare("SELECT * FROM center WHERE Id = ? LIMIT 1");
                        $stmt2->bind_param("i", $centerIddd); 
                        $stmt2->execute();

                        $result2 = $stmt2->get_result();
                        if ($center2 = $result2->fetch_assoc()) {
                            $LogotoRender = $center2['logo'];
                        } 
                    } else if ($userprofileId == 2 || $userprofileId == 5) { // guardian / other
                        $LogotoRender = $guardianphotooo ?: '../images/static-resources/no-profile-icon.jpg';
                    }


                    ?>
                    <img src='<?= $LogotoRender ?>' alt='<?= $LogotoRender ?>' class="h-10 w-10 rounded-full ml-2" />
                </div>
            <?php endif; 
        endforeach;
        ?>
    <?php endif; ?>

    <?php if (!empty($senderMessages)): ?>
        <?php 
        // Loop through the senderMessages array
        foreach ($senderMessages as $msg): 
            // Check if the current message is from the sender
            if ($msg['sender_id'] == $receiverId): ?>
                <!-- Receiver's Message (white background) -->
                <div class="flex items-start mb-4">
                    <img src="../images/bright.jpg" class="h-10 w-10 rounded-full mr-2" />
                    <div>
                        <div class="bg-gray-100 p-2 rounded-lg">
                            <p class="text-sm"><?= htmlspecialchars($msg['message']) ?></p>
                        </div>
                        <span class="text-xs text-gray-500">
                            <?= date('h:i A', strtotime($msg['datetime_sent'])) ?>
                        </span>
                    </div>
                </div>
            <?php else: ?>
                <!-- Sender's Message (blue background) -->
                <div class="flex items-start mb-4 justify-end">
                    <div>
                        <div class="bg-blue-500 p-2 rounded-lg text-white">
                            <p class="text-sm"><?= htmlspecialchars($msg['message']) ?></p>
                        </div>
                        
                        <span class="text-xs text-gray-200">
                            <?= date('h:i A', strtotime($msg['datetime_sent'])) ?>
                        </span>
                    </div>
                    <img src="../images/bright.jpg" class="h-10 w-10 rounded-full ml-2" />
                </div>
            <?php endif; 
        endforeach;
        ?>
    <?php endif; ?>
</div>


    <!-- Chat Input Form -->
    <form method="POST" action="">
        <!-- Hidden input fields for senderId and receiverId -->
        <input type="hidden" name="senderId" value="<?= $receiverId ?>" />
        <input type="hidden" name="receiverId" value="<?= $senderId ?>" />
        <div class="flex items-center border-t pt-2">
            <textarea name="message" class="w-full p-2 border rounded-lg focus:outline-none mb-0 resize-none" rows="2" placeholder="Write a message..."></textarea>
            <button type="submit" class="ml-2 px-4 py-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600">
                Send
            </button>
        </div>
    </form>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    const textarea = form.querySelector("textarea[name='message']");
    const senderId = form.querySelector("input[name='senderId']").value;
    const receiverId = form.querySelector("input[name='receiverId']").value;
    const chatMessages = document.getElementById("chat-messages");

    // --- Send message without reload ---
    form.addEventListener("submit", function (e) {
        e.preventDefault();
        const message = textarea.value.trim();
        if (message === "") return;

        // 🟢 PUT THE CODE RIGHT HERE:
        fetch("../controller/send_message.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({ senderId, receiverId, message })
        })
        .then(() => {
            textarea.value = "";
            fetchMessages(); // refresh chat messages in chatbox
            if (window.fetchMessagesList) window.fetchMessagesList(); // 🔄 refresh inbox in message.php
        })
        .catch(err => console.error("Send message error:", err));
    });

    // --- Function to load chat messages ---
    function fetchMessages() {
        fetch(`../controller/fetch_chat_messages.php?sender_id=${senderId}&receiver_id=${receiverId}`)
            .then(res => res.json())
            .then(messages => {
                chatMessages.innerHTML = "";
                messages.forEach(msg => {
                    const isMine = msg.sender_id == senderId;
                    const msgDiv = document.createElement("div");
                    msgDiv.className = `flex mb-2 ${isMine ? 'justify-end' : 'justify-start'}`;
                    msgDiv.innerHTML = `
                        <div class="${isMine ? 'bg-blue-500 text-white' : 'bg-gray-100 text-black'} p-2 rounded-lg max-w-[70%]">
                            <p>${msg.message}</p>
                            <span class="text-xs text-gray-400 block text-right">
                                ${new Date(msg.datetime_sent).toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                            </span>
                        </div>
                    `;
                    chatMessages.appendChild(msgDiv);
                });
                chatMessages.scrollTo({
                    top: chatMessages.scrollHeight,
                    behavior: 'smooth'
                });

            });
    }

    // --- Poll messages every 2s for real-time effect ---
    fetchMessages();
    setInterval(fetchMessages, 2000);
});


</script>


