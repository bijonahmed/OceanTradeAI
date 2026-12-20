/**
 * Global iOS style alert library
 * ---------------------------------------------------------------------------
 * Nuxt auto-imports every named export, so inside any <script setup> you can
 * call it directly (an explicit import also works):
 *
 *      iosAlert({ type: 'error', title: 'Minimum amount required', text: '...' })
 *      iosAlert({ type: 'success', title: 'Saved', text: 'Your change was saved.' })
 *      iosAlert({ type: 'success', title: 'Done', text: 'Closing…', timer: 1600 })
 *
 *      if (await iosConfirm({ title: 'Delete?', text: 'This cannot be undone.' })) { ... }
 *
 * Types: 'error' | 'success' | 'warning' | 'info' | 'primary'   (default: 'error')
 *        'primary' = brand purple, for confirmations such as logout / place order
 * Styles: ~/assets/css/ios-alert.css (registered in nuxt.config.ts → css: [])
 *
 * How the buttons work
 * --------------------
 * The action buttons are rendered inside SweetAlert2's `html` and wired up in
 * `willOpen` (which runs synchronously, before the popup is shown) with a
 * `didOpen` fallback. SweetAlert2's own confirm/cancel buttons are switched off
 * (`showConfirmButton: false`), so its internal "disable on first click" logic
 * can never leave a dead button behind. Closing goes through `Swal.close()`
 * plus a safety net that removes a stuck popup.
 * ---------------------------------------------------------------------------
 */
import Swal from 'sweetalert2'

const PRESETS = {
    error: { title: 'Error', glyph: '&#10005;' },    // ✕
    success: { title: 'Success', glyph: '&#10003;' }, // ✓
    warning: { title: 'Warning', glyph: '!' },
    info: { title: 'Info', glyph: 'i' },
    primary: { title: 'Confirm', glyph: '?' },
}

/** icon names SweetAlert2 actually knows — anything else falls back to 'question'
 *  (the visible glyph always comes from iconHtml, so this only keeps its
 *  own class bookkeeping / console quiet). */
const SWEET_ICONS = ['success', 'error', 'warning', 'info', 'question']
const iconFor = (type) => (SWEET_ICONS.includes(type) ? type : 'question')

const escapeHtml = (value) =>
    String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;')

const popupClass = (type, extra = '') =>
    `ios_alert ios_alert--${PRESETS[type] ? type : 'error'}${extra ? ' ' + extra : ''}`

/* ------------------------------------------------------------------ close */

/**
 * Safety net: if the popup is still on screen 600ms after a button press,
 * remove it manually so the user is never left with a stuck modal.
 * Only touches the container that belongs to this popup (a newer alert is safe).
 */
const forceCloseIfStuck = (popup) => {
    setTimeout(() => {
        const container = document.querySelector('.swal2-container')
        // only touch a container that still holds *our* popup — a newer alert
        // (or a popup that closed normally) must be left alone
        if (!container || !popup || !container.contains(popup)) return

        container.remove()
        ;['swal2-shown', 'swal2-height-auto', 'swal2-no-backdrop', 'swal2-toast-shown'].forEach(
            (cls) => {
                document.body.classList.remove(cls)
                document.documentElement.classList.remove(cls)
            },
        )
        document.body.style.removeProperty('overflow')
        document.body.style.removeProperty('padding-right')
    }, 600)
}

/* ----------------------------------------------------------------- buttons */

const actionsHtml = ({ showCancel, confirmText, cancelText }) => {
    if (confirmText === null) return ''
    return `<div class="ios_alert__actions">${
        showCancel
            ? `<button type="button" class="ios_alert__btn ios_alert__btn--cancel" data-ios-action="cancel">${escapeHtml(
                  cancelText,
              )}</button>`
            : ''
    }<button type="button" class="ios_alert__btn ios_alert__btn--confirm" data-ios-action="confirm">${escapeHtml(
        confirmText,
    )}</button></div>`
}

/** Bind our buttons — idempotent (willOpen + didOpen both call it). */
const wireButtons = (popup) => {
    if (!popup || popup.dataset.iosWired === '1') return
    popup.dataset.iosWired = '1'

    const confirmBtn = popup.querySelector('[data-ios-action="confirm"]')
    const cancelBtn = popup.querySelector('[data-ios-action="cancel"]')

    if (confirmBtn) {
        confirmBtn.addEventListener('click', () => {
            confirmBtn.disabled = true
            if (cancelBtn) cancelBtn.disabled = true
            Swal.close({ isConfirmed: true, isDenied: false, isDismissed: false })
            forceCloseIfStuck(popup)
        })
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            cancelBtn.disabled = true
            if (confirmBtn) confirmBtn.disabled = true
            Swal.close({
                isConfirmed: false,
                isDenied: false,
                isDismissed: true,
                dismiss: 'cancel',
            })
            forceCloseIfStuck(popup)
        })
    }

    // Enter confirms (SweetAlert2's own Enter handling is disabled with
    // showConfirmButton: false), ESC still dismisses through SweetAlert2.
    popup.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && confirmBtn && !confirmBtn.disabled) {
            e.preventDefault()
            confirmBtn.click()
        }
    })
}

/* ------------------------------------------------------------------ alerts */

/**
 * Show an iOS style alert.
 *
 * @param {Object}  options
 * @param {'error'|'success'|'warning'|'info'|'primary'} [options.type='error']
 * @param {string}  [options.title]
 * @param {string}  [options.text]     plain text (auto escaped)
 * @param {string}  [options.html]     raw HTML — takes precedence over text
 * @param {string}  [options.iconHtml] raw HTML for the badge glyph (overrides the preset)
 * @param {string}  [options.confirmText='OK']
 * @param {number}  [options.timer]    auto close after ms (no button shown)
 * @param {boolean} [options.allowOutsideClick=true]
 * @returns {Promise<SweetAlertResult>}
 */
export const iosAlert = ({
    type = 'error',
    title,
    text = '',
    html = '',
    iconHtml,
    confirmText = 'OK',
    timer,
    allowOutsideClick = true,
} = {}) => {
    const preset = PRESETS[type] || PRESETS.error
    const message = html || (text ? `<p class="ios_alert__text">${escapeHtml(text)}</p>` : '')
    const showActions = !timer

    return Swal.fire({
        title: title || preset.title,
        html: message + (showActions ? actionsHtml({ showCancel: false, confirmText, cancelText: '' }) : ''),
        icon: PRESETS[type] ? iconFor(type) : 'error',
        iconHtml: iconHtml || preset.glyph,
        showConfirmButton: false,
        showCancelButton: false,
        buttonsStyling: false,
        allowOutsideClick,
        allowEscapeKey: allowOutsideClick,
        ...(timer ? { timer } : {}),
        customClass: {
            popup: popupClass(type),
            title: 'ios_alert__title',
            htmlContainer: 'ios_alert__body',
        },
        willOpen: wireButtons,
        didOpen: wireButtons,
    })
}

/** Convenience wrappers — iosSuccess({ title, text }) / iosError({ title, text }) */
export const iosSuccess = (options = {}) => iosAlert({ ...options, type: 'success' })
export const iosError = (options = {}) => iosAlert({ ...options, type: 'error' })
export const iosWarning = (options = {}) => iosAlert({ ...options, type: 'warning' })
export const iosInfo = (options = {}) => iosAlert({ ...options, type: 'info' })

/**
 * iOS style confirm dialog (Cancel on the left, OK on the right).
 *
 *      if (await iosConfirm({ type: 'primary', title: 'Logout?', text: '…' })) { … }
 *
 * @param {Object}  options
 * @param {'error'|'success'|'warning'|'info'|'primary'} [options.type='warning']
 * @param {string}  [options.title]
 * @param {string}  [options.text]
 * @param {string}  [options.iconHtml] raw HTML for the badge glyph (overrides the preset)
 * @param {string}  [options.confirmText='OK']
 * @param {string}  [options.cancelText='Cancel']
 * @returns {Promise<boolean>} true when confirmed
 */
export const iosConfirm = ({
    type = 'warning',
    title = 'Are you sure?',
    text = '',
    iconHtml,
    confirmText = 'OK',
    cancelText = 'Cancel',
} = {}) => {
    const preset = PRESETS[type] || PRESETS.warning
    const message = text ? `<p class="ios_alert__text">${escapeHtml(text)}</p>` : ''

    return Swal.fire({
        title,
        html: message + actionsHtml({ showCancel: true, confirmText, cancelText }),
        icon: PRESETS[type] ? iconFor(type) : 'warning',
        iconHtml: iconHtml || preset.glyph,
        showConfirmButton: false,
        showCancelButton: false,
        buttonsStyling: false,
        allowOutsideClick: false,
        allowEscapeKey: false,
        customClass: {
            popup: popupClass(type, 'ios_alert--two'),
            title: 'ios_alert__title',
            htmlContainer: 'ios_alert__body',
        },
        willOpen: wireButtons,
        didOpen: wireButtons,
    }).then((result) => Boolean(result && result.isConfirmed))
}

/**
 * Colorful iOS style toast (non blocking) — for success / info messages.
 *
 *      iosToast({ type: 'success', title: 'Saved', text: 'Your change was saved.' })
 *
 * @param {Object}  options
 * @param {'error'|'success'|'warning'|'info'|'primary'} [options.type='success']
 * @param {string}  [options.title]
 * @param {string}  [options.text]
 * @param {string}  [options.iconHtml] raw HTML for the badge glyph (overrides the preset)
 * @param {number}  [options.timer=2400] auto close after ms
 * @returns {Promise<SweetAlertResult>}
 */
export const iosToast = ({
    type = 'success',
    title,
    text = '',
    iconHtml,
    timer = 2400,
} = {}) => {
    const preset = PRESETS[type] || PRESETS.success
    const message = text ? `<p class="ios_alert__text">${escapeHtml(text)}</p>` : ''

    return Swal.fire({
        toast: true,
        position: 'top-end',
        width: 'auto',
        timer,
        timerProgressBar: true,
        showConfirmButton: false,
        allowOutsideClick: false,
        allowEscapeKey: false,
        icon: PRESETS[type] ? iconFor(type) : 'success',
        iconHtml: iconHtml || preset.glyph,
        title: title || preset.title,
        html: message,
        customClass: {
            popup: popupClass(type, 'ios_alert--toast'),
            title: 'ios_alert__title',
            htmlContainer: 'ios_alert__body',
            timerProgressBar: 'ios_alert__progress',
        },
    })
}

export default iosAlert
