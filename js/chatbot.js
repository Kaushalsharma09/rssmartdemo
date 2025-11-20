const chatInput = document.querySelector(".chat-input textarea");
const sendChatBtn = document.querySelector(".send-btn");
const chatbox = document.querySelector(".chatbox");
const chatbotToggler = document.querySelectorAll(".chatbot-btn");
const closeBtn = document.querySelector(".close-btn");
let useMessage;
const inputInHeight = chatInput.scrollHeight;

const createChatLi = (message, className) => {
  const chatLi = document.createElement("li");
  chatLi.classList.add("chat", className);
  const chatContent =
    className === "outgoing"
      ? `<p></p>`
      : `<i class="fas fa-robot"></i><p></p>`;
  chatLi.innerHTML = chatContent;
  chatLi.querySelector("p").textContent = message;
  return chatLi;
};

const botResponses = {
  hi: "Hello! How can I assist you today?",
  "how are you":
    "I'm just a robot, so I don't have feelings, but thanks for asking!",
  bye: "Goodbye! Have a great day!",
};

const handleClick = () => {
  useMessage = chatInput.value.trim();

  if (!useMessage) return;

  chatInput.value = "";
  chatbox.appendChild(createChatLi(useMessage, "outgoing"));

  const botResponse = botResponses[useMessage.toLowerCase()];
  if (botResponse) {
    setTimeout(() => {
      chatbox.appendChild(createChatLi(botResponse, "incomming"));
    }, 1000);
  } else {
    setTimeout(() => {
      chatbox.appendChild(
        createChatLi("Sorry, I did not understand that.", "incomming")
      );
    }, 1000);
  }
};

chatInput.addEventListener("input", () => {
  chatInput.style.height = `${inputInHeight}px`;
  chatInput.style.height = `${chatInput.scrollHeight}px`;
});

chatbotToggler.forEach((e) => e.addEventListener("click", () => {
  document.querySelector(".chatbot-section").classList.toggle("show-chatbot");
}))
closeBtn.addEventListener("click", () => {
  document.querySelector(".chatbot-section").classList.remove("show-chatbot");
});

sendChatBtn.addEventListener("click", handleClick);
