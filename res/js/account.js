const contentDiv = document.getElementById('content')
const section = document.getElementById('section')

const sectionInfo = document.getElementById('personal-info')
const sectionSecurity = document.getElementById('security')
const sectionAPI = document.getElementById('api')

const phoneNav = document.getElementById('phoneNav')
const logoutLink = document.getElementById('logout')

let content = window.document.baseURI.split('#').at(-1)

function setContent(id) {
    let found = false;
    
    document.querySelectorAll('#content > div').forEach((e, i) => {
        if (e.id == id) {
            e.style.display = 'flex'
            section.setAttribute('style', `--active-id: ${i};`)
            window.location.hash = e.id;
            phoneNav.value = id
            found = true
        }
        else {
            e.style.display = 'none'
        }
    })

    if (!found) {
        sectionInfo.style.display = 'flex'
        section.setAttribute('style', `--active-id: 0;`)
        window.location.hash = 'personal-info';
        phoneNav.value = 'personal-info'
    }
}

setContent(content)

document.querySelectorAll('li[tabindex]').forEach(el => {
  el.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') el.click();
  });
});

phoneNav.addEventListener('change', (e) => {
    const value = phoneNav.value
    if (value == "logout") {
        logoutLink.click()
    } else {
        setContent(value)
    } 
})