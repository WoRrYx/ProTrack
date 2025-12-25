<?php require_once '../app/views/inc/header.php'; ?>

<div class="pagetitle">
  <h1>Messages</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>">Home</a></li>
      <li class="breadcrumb-item active">Messages</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">

    <!-- Contacts List -->
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Conversations</h5>
          <div id="contacts-list" class="list-group">
            <!-- Dynamic contacts -->
          </div>
        </div>
      </div>
    </div>

    <!-- Chat Area -->
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title" id="chat-title">Select a conversation</h5>

          <div id="chat-messages"
            style="height: 400px; overflow-y: auto; border: 1px solid #ddd; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
            <p class="text-muted text-center">No conversation selected</p>
          </div>

          <!-- Send Message Form -->
          <form id="send-message-form" style="display: none;">
            <input type="hidden" name="receiver_id" id="receiver_id">
            <div class="input-group">
              <input type="text" class="form-control" name="message" id="message_input"
                placeholder="Type your message..." required>
              <button class="btn btn-primary" type="submit">
                <i class="bi bi-send"></i> Send
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- New Message Modal -->
<div class="modal fade" id="newMessageModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">New Message</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="new-message-form">
          <div class="mb-3">
            <label class="form-label">To:</label>
            <select class="form-select" name="receiver_id" required>
              <option value="">Select recipient...</option>
              <!-- Will be populated dynamically -->
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Message:</label>
            <textarea class="form-control" name="message" rows="4" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
  .message-bubble {
    max-width: 70%;
    padding: 10px 15px;
    border-radius: 15px;
    margin-bottom: 10px;
    clear: both;
  }

  .message-sent {
    background-color: #0d6efd;
    color: white;
    float: right;
    border-bottom-right-radius: 5px;
  }

  .message-received {
    background-color: #f1f1f1;
    color: #333;
    float: left;
    border-bottom-left-radius: 5px;
  }

  .contact-item {
    cursor: pointer;
    transition: background-color 0.2s;
  }

  .contact-item:hover {
    background-color: #f5f5f5;
  }

  .contact-item.active {
    background-color: #e3f2fd;
  }

  .unread-badge {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
  }
</style>

<script>
  let currentReceiverId = null;
  let chatRefreshInterval = null;

  document.addEventListener('DOMContentLoaded', function () {
    loadContacts();
  });

  function loadContacts() {
    fetch('<?php echo URLROOT; ?>/message/getContacts')
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          displayContacts(data.contacts);
        }
      });
  }

  function displayContacts(contacts) {
    const container = document.getElementById('contacts-list');

    if (contacts.length === 0) {
      container.innerHTML = '<p class="text-muted">No conversations yet</p>';
      return;
    }

    let html = '';
    contacts.forEach(contact => {
      html += `
      <div class="list-group-item contact-item position-relative" onclick="openChat(${contact.contact_id}, '${contact.contact_name}')">
        <div class="d-flex w-100 justify-content-between">
          <h6 class="mb-1">${contact.contact_name}</h6>
          <small>${new Date(contact.last_message_time).toLocaleDateString()}</small>
        </div>
        <small class="text-muted">${contact.contact_role}</small>
        ${contact.unread_count > 0 ? `<span class="badge bg-danger unread-badge">${contact.unread_count}</span>` : ''}
      </div>
    `;
    });

    container.innerHTML = html;
  }

  function openChat(userId, userName) {
    currentReceiverId = userId;
    document.getElementById('receiver_id').value = userId;
    document.getElementById('chat-title').textContent = `Chat with ${userName}`;
    document.getElementById('send-message-form').style.display = 'block';

    // Highlight active contact
    document.querySelectorAll('.contact-item').forEach(item => {
      item.classList.remove('active');
    });
    event.target.closest('.contact-item').classList.add('active');

    loadConversation(userId);

    // Auto-refresh chat every 5 seconds
    if (chatRefreshInterval) clearInterval(chatRefreshInterval);
    chatRefreshInterval = setInterval(() => loadConversation(userId), 5000);
  }

  function loadConversation(userId) {
    fetch(`<?php echo URLROOT; ?>/message/getConversation?user_id=${userId}`)
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          displayMessages(data.messages);
        }
      });
  }

  function displayMessages(messages) {
    const container = document.getElementById('chat-messages');
    const currentUserId = <?php echo $_SESSION['user_id']; ?>;

    if (messages.length === 0) {
      container.innerHTML = '<p class="text-muted text-center">No messages yet. Start the conversation!</p>';
      return;
    }

    let html = '';
    messages.forEach(msg => {
      const isSent = msg.sender_id == currentUserId;
      const messageClass = isSent ? 'message-sent' : 'message-received';

      html += `
      <div class="message-bubble ${messageClass}">
        <div>${msg.message}</div>
        <div style="font-size: 0.75rem; margin-top: 5px; opacity: 0.7;">
          ${new Date(msg.sent_at).toLocaleTimeString()}
        </div>
      </div>
      <div style="clear: both;"></div>
    `;
    });

    container.innerHTML = html;
    container.scrollTop = container.scrollHeight;
  }

  // Send message form
  document.getElementById('send-message-form').addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;

    fetch('<?php echo URLROOT; ?>/message/send', {
      method: 'POST',
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        submitBtn.disabled = false;
        if (data.status === 'success') {
          document.getElementById('message_input').value = '';
          loadConversation(currentReceiverId);
        } else {
          showToast(data.message || 'فشل إرسال الرسالة', 'error');
        }
      })
      .catch(() => {
        submitBtn.disabled = false;
        showToast('حدث خطأ في الإرسال', 'error');
      });
  });
</script>

<?php require_once '../app/views/inc/footer.php'; ?>