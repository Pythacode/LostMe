const usernameInput = document.getElementById('username')
const mailInput = document.getElementById('mail')
const umamiInput = document.getElementById('umami_consent')
const notifsContainer = document.getElementById('notifs')

function remove_notif(main) {
    main.style.opacity = 0
    main.style.height = 0
    main.addEventListener('transitionend', () => {
        if (e.propertyName === 'height') {
            main.remove()
        }
    })
}

function notif(type, titleText, text) {
    const main = document.createElement('div')
    main.className = `notif notif-${type}`
    
    const border = document.createElement('div')
    border.className = `border`
    main.appendChild(border)

    const content = document.createElement('div')
    content.classList.add('notif-content')

    const title = document.createElement('h3')
    title.innerText = titleText
    content.appendChild(title)

    const contentText = document.createElement('p')
    contentText.innerText = text
    content.appendChild(contentText)

    main.appendChild(content)

    const progressBar = document.createElement('div')
    progressBar.classList.add('progressBar')
    main.appendChild(progressBar)

    progressBar.addEventListener('animationend', () => {
        progressBar.style.display = 'none'
        remove_notif(main)
    })

    notifsContainer.appendChild(main)
}

async function updateUsername() {
    usernameInput.disabled = true
    usernameInput.classList.add('wait')
    try {
        const response = await fetch('/account/updateData.php', {
            method: 'UPDATE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ type : 'username', username : usernameInput.value })
        });

        const data = await response.json();
        
        if (!response.ok) {
            notif('error', 'Erreur', data.error)
        } else {
            notif('succes', 'Succès', data.message)
        }

        usernameInput.value = data.username
        usernameInput.disabled = false
        usernameInput.classList.remove('wait')

    } catch (err) {
        console.error(err);
    }
}

async function updateMail() {
    if (mailInput.reportValidity()) {
        mailInput.disabled = true
        mailInput.classList.add('wait')
        try {
            const response = await fetch('/account/updateData.php', {
                method: 'UPDATE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ type : 'mail', email : mailInput.value })
            });

            const data = await response.json();
            
            if (!response.ok) {
                notif('error', 'Erreur', data.error)
            } else {
                notif('succes', 'Succès', data.message)
            }

            mailInput.value = data.email
            mailInput.disabled = false
            mailInput.classList.remove('wait')

        } catch (err) {
            console.error(err);
        }
    }
}

async function updateUmami() {
    umamiInput.disabled = true
    umamiInput.classList.add('wait')
    try {
        const response = await fetch('/account/updateData.php', {
            method: 'UPDATE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ type : 'umami_consent', umami_consent : umamiInput.checked })
        });

        const data = await response.json();
        
        if (!response.ok) {
            notif('error', 'Erreur', data.error)
        } else {
            notif('succes', 'Succès', data.message)
        }

        umamiInput.checked = data.umami_consent
        umamiInput.disabled = false
        umamiInput.classList.remove('wait')

    } catch (err) {
        console.error(err);
    }
}

usernameInput.addEventListener('change', updateUsername)
mailInput.addEventListener('change', updateMail)
umamiInput.addEventListener('change', updateUmami)