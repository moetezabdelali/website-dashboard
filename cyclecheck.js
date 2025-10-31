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
    const cyid = document.getElementById("cyid").value;
    const nbract = document.getElementById("nbract").value;
    const nbrsal = document.getElementById("nbrsal").value;
    const t = document.getElementById("t").selectedIndex;
    const m = document.getElementById("m").selectedIndex;
    const lieu = document.getElementById("lieu").value;
    const gouv = document.getElementById("gouv").value;
    const pede = document.getElementById("pede").value;
    const pea = document.getElementById("pea").value;
    const horai = document.getElementById("horai").value;
    const formid = document.getElementById("formid").value;
    const entr = document.getElementById("entr").value;

    if (cyid.length !== 2 || cyid === "" || !num(cyid)) {
        alert("Cycle Id est Court");
        return false;
    }
    if (nbract === "" || nbract == 0) {
        alert("Nombre D'action Doit Etre Plus Que 0");
        return false;
    }
    if (!num(nbract)) {
        alert("Nombre D'action Doit Etre Numerique");
        return false;
    }
    if (nbrsal === "" || nbrsal == 0) {
        alert("Nombre D'salle Doit Etre Plus Que 0");
        return false;
    }
    if (!num(nbrsal)) {
        alert("Nombre D'salle Doit Etre Numerique");
        return false;
    }
    if (t === 0) {
        alert("Choisir le theme");
        return false;
    }
    if (m === 0) {
        alert("Choisir le mode");
        return false;
    }
    if (lieu === "") {
        alert("Saisir le lieu");
        return false;
    }
    if (alpha(lieu)) {
        alert("le lieu doit être alphabétique");
        return false;
    }
    if (gouv === "") {
        alert("Saisir le Gouvernorat");
        return false;
    }
    if (!alpha(gouv)) {
        alert("la Gouvernorat doit être alphabétique");
        return false;
    }
    if (horai.length !== 8 || horai === "" || horai.charAt(2) !== ":" || horai.charAt(5) !== ":" || isNaN(p1) || isNaN(p2) || isNaN(p3)) {
        alert("Votre Horaire de faux");
        return false;
    }
    if (formid.length !== 6 || formid === "" || !num(formid)) {
        alert("Formateur Id est Faux");
        return false;
    }
    if (entr === "" || !alpha(entr)) {
        alert("Votre Entreprise doit être alphabétique");
        return false;
    }
}
