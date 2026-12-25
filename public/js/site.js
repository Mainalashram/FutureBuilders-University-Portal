// A form is sent only once, even when somebody presses the button twice.
// A form that deletes something asks first, the question stands in its data-confirm.
// يُرسل النموذج مرة واحدة حتى لو ضُغط الزر مرتين
// والنموذج الذي يحذف شيئًا يسأل أولًا، ونص السؤال مكتوب فيه
let sent = new WeakSet()

document.addEventListener('submit', (event) => {
    const { confirm: question } = event.target.dataset

    if (sent.has(event.target) || (question && !window.confirm(question))) {
        event.preventDefault()
        return
    }

    sent.add(event.target)
})

// Coming back with the back button makes the form usable again.
// العودة بزر الرجوع تجعل النموذج صالحًا للإرسال من جديد
window.addEventListener('pageshow', () => { sent = new WeakSet() })
