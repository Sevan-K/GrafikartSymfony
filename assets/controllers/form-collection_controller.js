import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    connect() {
        console.log("bousin");

        this.index = this.element.childElementCount;

        const btn = document.createElement("button");
        btn.setAttribute("class", "btn btn-secondary");
        btn.innerText = "Ajouter un ingrédient";
        btn.setAttribute("type", "button");
        btn.addEventListener("click", this.addElement);

        this.element.append(btn);

        // document.getElementById("recipe_quantities").append(btn);
    }
    /**
     *
     * @param {MouseEvent} e
     */
    addElement = (e) => {
        e.preventDefault();
        const element = document
            .createRange()
            .createContextualFragment(
                this.element.dataset["prototype"].replaceAll(
                    "__name__",
                    this.index,
                ),
            ).firstElementChild;

        this.index++;

        e.currentTarget.insertAdjacentElement("beforebegin", element);
    };
}
