const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
let requestInProgress = false;
let alertTimer;

function showAuthAlert(type, message) {
    const alert = document.getElementById(type === 'success' ? 'success' : 'error');
    const messageNode = document.getElementById(type === 'success' ? 'successmsg' : 'alertmsg');
    if (!alert || !messageNode) return;
    document.querySelectorAll('.kk-auth-alert.is-visible').forEach((node) => node.classList.remove('is-visible'));
    messageNode.textContent = message;
    alert.classList.add('is-visible');
    window.clearTimeout(alertTimer);
    alertTimer = window.setTimeout(() => alert.classList.remove('is-visible'), type === 'success' ? 2600 : 5000);
}

async function postJson(url, data) {
    const response = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify(data)
    });
    const payload = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(payload.message || 'Something went wrong. Please try again.');
    return payload;
}

async function login() {
    if (requestInProgress) return;
    requestInProgress = true;
    const button = document.getElementById('loginbtn');
    button?.setAttribute('disabled', 'disabled');
    try {
        const result = await postJson('/login', {
            username: document.getElementById('usernamefield')?.value.trim(),
            password: document.getElementById('passfield')?.value,
            remember: document.getElementById('rememberme')?.checked ? 1 : 0
        });
        if (result.type === 'two_factor' || result.type === 'redirect') {
            window.location.assign(result.url);
        } else {
            throw new Error('Unexpected login response.');
        }

    } catch (error) {
        showAuthAlert('error', error.message);
    } finally {
        requestInProgress = false;
        button?.removeAttribute('disabled');
    }

}

async function register() {
    if (requestInProgress) return;
    requestInProgress = true;
    const button = document.getElementById('regbtn');
    button?.setAttribute('disabled', 'disabled');
    try {
        const result = await postJson('/register', {
            username: document.getElementById('usernamefield')?.value.trim(),
            email: document.getElementById('emailfield')?.value.trim(),
            password: document.getElementById('passfield')?.value,
            rememberme: document.getElementById('rememberme')?.checked ? 1 : 0,
            policy: document.getElementById('policy')?.checked ? 1 : 0
        });
        if (result.type === 'redirect') window.location.assign(result.url);
        else throw new Error('Unexpected registration response.');
    } catch (error) {
        showAuthAlert('error', error.message);
    } finally {
        requestInProgress = false;
        button?.removeAttribute('disabled');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.kk-auth-alert [data-dismiss]').forEach((button) => {
        button.addEventListener('click', () => button.closest('.kk-auth-alert')?.classList.remove('is-visible'));
    });
});
