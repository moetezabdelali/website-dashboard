function alphanum(ch){
	ok=true
	i=0
	while (ok && i<ch.length){
		c=ch.charAt(i)
		if (!(c>="A" && c<="Z" || c>="a" &&  c<="z"  || c>="0" && c<="9")){
			ok=false
		}
		else{
			i++
		}
	return ok
	}
}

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
    const np= document.getElementById("np").value;
    const mdp= document.getElementById("mdp").value;
    const cin = document.getElementById("cin").value;
    const dir= document.getElementById("dir").selectedIndex;
    const entr = document.getElementById("entr").value;
    if (np === "" || alpha(np)) {
        alert("Nom Et Prenom est faux");
        return false;
    }
    if (mdp=="" || !alphanum(mdp)){
		alert("Votre Mot De Passe est Faux")
		return false
	}
    if (cin === "" || cin.length!=6) {
        alert("Cin est faux");
        return false;
    }
    if (dir==0) {
        alert("Direction est faux");
        return false;
    }
    if (entr === "" || !alpha(entr)) {
        alert("Votre Entreprise doit être alphabétique");
        return false;
    }
}
