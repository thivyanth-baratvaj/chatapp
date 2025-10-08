const form = document.getElementById('chat-form');
const chatBox = document.getElementById('chat-box');

form.addEventListener('submit', function(e) {
  e.preventDefault();

  const message = document.getElementById('message').value;

  if (message) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'send.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.send('message=' + encodeURIComponent(message));
    document.getElementById('message').value = '';
  }
});

setInterval(() => {
  const xhr = new XMLHttpRequest();
  xhr.open('GET', 'fetch.php', true);
  xhr.onload = function() {
    if (this.status === 200) {
      chatBox.innerHTML = this.responseText;
    }
  }
  xhr.send();
}, 1500);
