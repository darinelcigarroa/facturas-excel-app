// resources/js/utils/toast.js
import Toastify from 'toastify-js'

export const toastSuccess = (message = 'Operación completada exitosamente.') => {
    Toastify({
        text: message,
        duration: 3000,
        gravity: 'bottom',
        position: 'right',
        backgroundColor: 'linear-gradient(to right, #00b09b, #96c93d)',
        stopOnFocus: true,
        style: {
            marginRight: '16px', // 📏 separación lateral derecha
            marginBottom: '20px'  // 📏 separación del borde inferior
        },
    }).showToast()
}

export const toastError = (message = 'Se produjo un error.') => {
    Toastify({
        text: message,
        duration: 4000,
        gravity: 'bottom',
        position: 'right',
        backgroundColor: 'linear-gradient(to right, #e53935, #e35d5b)',
        stopOnFocus: true,
        style: {
            marginRight: '16px', // 📏 separación lateral derecha
            marginBottom: '20px'  // 📏 separación del borde inferior
        },
    }).showToast()
}

export const toastInfo = (message = 'Aquí hay algo de información.') => {
    Toastify({
        text: message,
        duration: 3000,
        gravity: 'bottom',
        position: 'right',
        backgroundColor: 'linear-gradient(to right, #2196f3, #6ec6ff)',
        stopOnFocus: true,
        style: {
            marginRight: '16px', // 📏 separación lateral derecha
            marginBottom: '20px'  // 📏 separación del borde inferior
        },
    }).showToast()
}
