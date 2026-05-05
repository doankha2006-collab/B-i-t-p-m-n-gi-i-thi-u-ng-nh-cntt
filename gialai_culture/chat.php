<?php 
$page_title = "Chat AI - Hỏi về Văn hóa Gia Lai";
include 'includes/header.php'; 
?>
<div class="container my-5">
    <h2 class="mb-4">🤖 Chat AI Văn Hóa Gia Lai</h2>
    <div class="card">
        <div id="chat-box" class="card-body" style="height: 500px; overflow-y: auto; background:#f8f9fa;">
            <!-- Tin nhắn sẽ hiện ở đây -->
        </div>
        <div class="card-footer">
            <div class="input-group">
                <input type="text" id="user-input" class="form-control" placeholder="Hỏi về lễ hội, ẩm thực, dân tộc Bahnar...">
                <button onclick="sendMessage()" class="btn btn-success">Gửi</button>
            </div>
        </div>
    </div>
</div>

<script>
// Chat AI (dùng Grok, Gemini, hoặc OpenAI)
async function sendMessage() {
    const input = document.getElementById('user-input');
    const box = document.getElementById('chat-box');
    const message = input.value.trim();
    if (!message) return;

    box.innerHTML += `<p><strong>Bạn:</strong> ${message}</p>`;
    box.scrollTop = box.scrollHeight;
    input.value = '';

    // Hiển thị "Đang nghĩ..."
    const loadingId = 'loading-' + Date.now();
    box.innerHTML += `<p id="${loadingId}"><strong>AI:</strong> Đang suy nghĩ...</p>`;
    box.scrollTop = box.scrollHeight;

    try {
        const res = await fetch('https://api.groq.com/openai/v1/chat/completions', {  // Hoặc dùng Gemini / OpenAI
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                // 'Authorization': 'Bearer YOUR_API_KEY'   // Thêm key nếu dùng API thật
            },
            body: JSON.stringify({
                model: "mixtral-8x7b-32768",   // Hoặc gemini-1.5-flash
                messages: [{
                    role: "system",
                    content: "Bạn là chuyên gia về văn hóa Gia Lai, Bahnar, Jrai, lễ hội, ẩm thực Tây Nguyên. Trả lời bằng tiếng Việt, thân thiện và chi tiết."
                }, {
                    role: "user",
                    content: message
                }]
            })
        });

        const data = await res.json();
        const reply = data.choices[0].message.content;

        document.getElementById(loadingId).remove();
        box.innerHTML += `<p><strong>AI:</strong> ${reply}</p>`;
        box.scrollTop = box.scrollHeight;

    } catch(e) {
        document.getElementById(loadingId).innerHTML = `<strong>AI:</strong> Xin lỗi, tôi đang gặp lỗi. Vui lòng thử lại sau.`;
    }
}

// Nhấn Enter để gửi
document.getElementById('user-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') sendMessage();
});
</script>

<?php include 'includes/footer.php'; ?>