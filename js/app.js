 function navigateTo(viewId) {
            document.querySelectorAll('.page-view').forEach(view => view.classList.add('hidden'));
            document.getElementById(`view-${viewId}`).classList.remove('hidden');
            window.scrollTo(0, 0);
        }

        function scrollToSection(elementId) {
            navigateTo('landing');
            setTimeout(() => {
                document.getElementById(elementId).scrollIntoView({ behavior: 'smooth' });
            }, 50);
        }

        function switchDashboardTab(tabId) {
            document.querySelectorAll('.tab-view').forEach(tab => tab.classList.add('hidden'));
            document.querySelectorAll('.menu-link').forEach(link => link.classList.remove('active'));
            document.getElementById(`tab-${tabId}`).classList.remove('hidden');
            if (event && event.target) event.target.classList.add('active');
        }

        function executeMockLogin() {
            document.getElementById('public-nav-links').classList.add('hidden');
            document.getElementById('auth-header-actions').classList.add('hidden');
            navigateTo('dashboard');
            switchDashboardTab('dash-home');
        }

        function executeLogout() {
            document.getElementById('public-nav-links').classList.remove('hidden');
            document.getElementById('auth-header-actions').classList.remove('hidden');
            document.getElementById('input-email').value = '';
            document.getElementById('input-pass').value = '';
            navigateTo('landing');
        }

        // COUNTRY SELECTOR ENGINE
        function toggleCountryDropdown() {
            document.getElementById('country-dropdown').classList.toggle('hidden');
        }

        function changeCountry(flag, currencyContext) {
            document.getElementById('selected-flag-display').innerText = flag;
            toggleCountryDropdown();
            
            // Simulates updating dashboard balance metrics into local currency variations
            const balanceNode = document.getElementById('dashboard-balance-display');
            if (currencyContext === 'UK') balanceNode.innerText = '£1,120,410.00';
            else if (currencyContext === 'EU') balanceNode.innerText = '€1,311,920.00';
            else if (currencyContext === 'CA') balanceNode.innerText = 'CA$1,940,820.00';
            else balanceNode.innerText = '$1,402,293.00';
        }

        // Close country drawer if user clicks outside context area boundary
        window.onclick = function(event) {
            if (!event.target.matches('.country-circle-trigger') && !event.target.matches('#selected-flag-display')) {
                const dropdown = document.getElementById('country-dropdown');
                if (dropdown && !dropdown.classList.contains('hidden')) {
                    dropdown.classList.add('hidden');
                }
            }
        }

// Quick Action
const actions = {
      'qa-topup': 'Top Up — feature coming soon!',
      'qa-goals': 'Savings Goals — feature coming soon!',
      'qa-bills': 'Bill Payment — feature coming soon!',
    };

    Object.entries(actions).forEach(([id, msg]) => {
      const el = document.getElementById(id);
      if (el) el.addEventListener('click', () => alert(msg));
    });

function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');

    localStorage.setItem(
        "darkMode",
        document.body.classList.contains("dark-mode")
    );
}

window.onload = () => {
    if(localStorage.getItem("darkMode") === "true"){
        document.body.classList.add("dark-mode");
    }
}


function toggleAIChat() {
    document.getElementById('ai-chat-box')
    .classList.toggle('hidden');
}

function sendAIMessage() {

    const input = document.getElementById('ai-input');
    const messages = document.getElementById('ai-chat-messages');

    const userMessage = input.value.trim();

    if(userMessage === "") return;

    messages.innerHTML += `
        <div class="ai-message">
            ${userMessage}
        </div>
    `;

    setTimeout(() => {

        let response =
        "I can help track spending, transfers and savings goals.";

        if(userMessage.toLowerCase().includes("save")){
            response =
            "Saving 20% of monthly income is recommended.";
        }

        if(userMessage.toLowerCase().includes("invest")){
            response =
            "Diversified investments reduce long-term financial risk.";
        }
         if(userMessage.toLowerCase().includes("you")){
            response =
            "I dont have a feeling, I can assist you";
        }

        messages.innerHTML += `
            <div class="ai-message">
                ${response}
            </div>
        `;

        messages.scrollTop = messages.scrollHeight;

    },1000);

    input.value = "";
}


function showSection(sectionId, element){

    // Hide all sections
    document.querySelectorAll('.dashboard-section')
    .forEach(section => {
        section.style.display = "none";
    });

    // Show selected section
    document.getElementById(sectionId)
    .style.display = "block";

    // Remove active class from all nav items
    document.querySelectorAll('.nav-item')
    .forEach(item => {
        item.classList.remove('active');
    });

    // Add active class to clicked item
    if(element){
        element.classList.add('active');
    }
}

function toggleSidebar(){

    document
    .querySelector('.sidebar')
    .classList.toggle('active');

    document
    .querySelector('.sidebar-overlay')
    .classList.toggle('active');

}

// Acc no

 document.getElementById("account_number")
      .addEventListener("keyup", function() {

        let accountNumber = this.value;

        fetch("backend/check_account.php", {

            method: "POST",

            headers: {
              "Content-Type": "application/x-www-form-urlencoded"
            },

            body: "account_number=" +
              encodeURIComponent(accountNumber)

          })

          .then(response => response.text())

          .then(data => {

            document.getElementById(
                "receiver-name"
              ).innerHTML =
              "<span style='color:green'>" +
              data +
              "</span>";

          });

      });
