const reminderSound = new Audio("/FamilyCare/assets/sounds/reminder.mp3");

reminderSound.preload = "auto";
reminderSound.loop = true;
reminderSound.volume = 1.0;

let audioUnlocked = false;
let currentReminderId = null;
let reminderPopup = null;

// Enable sound button
const soundButton = document.createElement("button");

soundButton.innerHTML = "🔔 Enable Reminder Sound";

soundButton.style.position = "fixed";
soundButton.style.bottom = "20px";
soundButton.style.right = "20px";
soundButton.style.zIndex = "99998";
soundButton.style.padding = "10px 16px";
soundButton.style.border = "none";
soundButton.style.borderRadius = "10px";
soundButton.style.background = "#198754";
soundButton.style.color = "white";
soundButton.style.fontWeight = "600";
soundButton.style.cursor = "pointer";

document.body.appendChild(soundButton);

soundButton.addEventListener("click", function () {

    reminderSound.play()
        .then(() => {

            reminderSound.pause();
            reminderSound.currentTime = 0;

            audioUnlocked = true;

            soundButton.innerHTML = "✓ Reminder Sound Enabled";
            soundButton.style.background = "#6c757d";

            setTimeout(() => {
                soundButton.remove();
            }, 2000);

            console.log("Reminder sound enabled");

        })
        .catch(error => {
            console.log("Could not enable sound:", error);
        });
});
function unlockAudio() {
    if (audioUnlocked) return;

    reminderSound.play()
        .then(() => {
            reminderSound.pause();
            reminderSound.currentTime = 0;
            audioUnlocked = true;
            console.log("AUDIO UNLOCKED");
        })
        .catch(error => {
            console.log("Audio unlock failed:", error);
        });
}


function checkReminder() {

    fetch("update_reminder_status.php")
        .then(response => response.json())
        .then(data => {

            console.log("Reminder data:", data);

            if (data.play) {

                currentReminderId = data.reminder_id;

                if (audioUnlocked) {
                    reminderSound.currentTime = 0;
                    reminderSound.loop = true;

                    reminderSound.play()
                        .catch(err => {
                            console.log("Sound failed:", err);
                        });
                }

                showReminderPopup(
                    data.medicine_name,
                    data.member_name
                );
            }

        })
        .catch(err => {
            console.log("Reminder check failed:", err);
        });
}

function showReminderPopup(medicine, member) {

    // Don't create duplicate popup
    if (reminderPopup) return;

    reminderPopup = document.createElement("div");

    reminderPopup.innerHTML = `
        <div style="
            position: fixed;
            top: 25px;
            right: 25px;
            width: 350px;
            background: white;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.20);
            z-index: 99999;
            border-left: 5px solid #dc3545;
        ">

            <div style="
                font-size: 20px;
                font-weight: 700;
                margin-bottom: 12px;
            ">
                🔔 Medicine Reminder
            </div>

            <div style="margin-bottom: 15px;">
                <strong>Medicine:</strong> ${medicine}<br>
                <strong>Family Member:</strong> ${member}
            </div>

            <button id="takenReminderBtn"
                style="
                    width: 100%;
                    border: none;
                    padding: 10px;
                    border-radius: 10px;
                    background: #198754;
                    color: white;
                    font-weight: 600;
                    cursor: pointer;
                ">
                ✓ Taken
            </button>

        </div>
    `;

    document.body.appendChild(reminderPopup);

    document
        .getElementById("takenReminderBtn")
        .addEventListener("click", markReminderTaken);
}

function markReminderTaken() {

    if (!currentReminderId) return;

    // Stop sound immediately
    reminderSound.pause();
    reminderSound.currentTime = 0;
    reminderSound.loop = false;

    fetch("take_reminder.php?id=" + currentReminderId)
        .then(() => {

            if (reminderPopup) {
                reminderPopup.remove();
                reminderPopup = null;
            }

            currentReminderId = null;

            console.log("Reminder marked as Taken");
        })
        .catch(err => {
            console.log("Failed to mark reminder as taken:", err);
        });
}

checkReminder();

setInterval(checkReminder, 30000);