import { escape } from 'lodash'

/**
 * Messages and tooltips show plain text: UIkit reads them as HTML by default.
 *
 * @param {Object} UIkit
 */
export function plainTextUikit (UIkit) {
    const tooltip = UIkit.components.tooltip.prototype
    const init = tooltip.init

    tooltip.init = function () {
        const src = this.options.src
        this.options.src = (element) => {
            const title = typeof src === 'function' ? src(element) : src
            return typeof title === 'string' ? escape(title) : title
        }
        init.call(this)
    }

    UIkit.notify.message.prototype.content = function (text) {
        const container = this.element.find('>div')
        if (!text) {
            return container.text()
        }
        container.text(text)

        return this
    }
}
