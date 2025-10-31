function alpha(ch) {
    let ok = true;
    let i = 0;
    while (ok && i < ch.length) {
        const c = ch.charAt(i);
        if (!((c >= "A" && c <= "Z") || (c >= "a" && c <= "z") || (c == ""))) {
            ok = false;
        } else {
            i++;
        }
    }
    return ok;
}

function num(ch) {
    let ok = true;
    let i = 0;
    while (ok && i < ch.length) {
        const c = ch.charAt(i);
        if (!(c >= "0" && c <= "9")) {
            ok = false;
        } else {
            i++;
        }
    }
    return ok;
}

function verif() {
    const formid = document.getElementById("formid").value;
    const np= document.getElementById("np").value;
    const cin = document.getElementById("cin").value;
    const spec = document.getElementById("spec").value;
    const direc = document.getElementById("direc").value;
    if (formid.length !== 4 || formid === "" || !num(formid)) {
        alert("Formateur Id est Faux");
        return false;
    }
    if (np === "" || alpha(np)) {
        alert("Nom Et Prenom est faux");
        return false;
    }
    if (cin === "" || cin.length!=6) {
        alert("Cin est faux");
        return false;
    }
    if (spec === "" || !alpha(spec)) {
        alert("Specialite est faux");
        return false;
    }
    if (direc === "" || alpha(direc)) {
        alert("Direction est faux");
        return false;
    }
}
