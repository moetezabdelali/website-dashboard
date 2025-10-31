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


function verif(){
    mdp=document.getElementById("password").value
    if (mdp=="" || !alphanum(mdp)){
		alert("Votre Mot De Passe est Faux")
		return false
	}
}