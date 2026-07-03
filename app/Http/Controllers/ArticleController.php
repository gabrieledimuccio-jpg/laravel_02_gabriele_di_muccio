<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;

class ArticleController extends Controller
{
public function articoli($title){
$arrayArticle = [
[
'titolo' => 'Per chi inizia da zero',
'sottotitolo' => 'Il manuale del pollice verde: 5 segreti per non far morire le tue prime piante',
'testo' => "Iniziare a prendersi cura delle piante può fare paura. Il timore di vederle appassire è comune, ma bastano poche regole precise per trasformare il tuo balcone in un piccolo paradiso verde.Scegli la luce giusta: Osserva dove batte il sole prima di comprare una pianta.Tocca il terreno: Acqua solo se i primi due centimetri di terra sono asciutti.Il vaso conta: Usa sempre contenitori con i fori di drenaggio sul fondo.Inizia con piante facili: Il potos o la sansevieria per l'interno sono indistruttibili.Non esagerare: Troppa acqua uccide più della siccità. Il segreto principale resta l'osservazione quotidiana. Le foglie parlano: se si afflosciano hanno sete, se ingialliscono forse stai esagerando con le annaffiature."
],
[
'titolo' => "Focus sull'orto domestico",
'sottotitolo' => "Dall'orto alla tavola: come coltivare i pomodori perfetti sul balcone",
'testo' => "Non serve un grande terreno per raccogliere verdura fresca e saporita. Il pomodoro è il re dell'orto urbano e, con i giusti accorgimenti, regala enormi soddisfazioni anche in vaso.Varietà nane: Scegli il pomodoro ciliegino o datterino per il balcone.Sole diretto: Posiziona il vaso in un punto che riceva almeno 6 ore di luce al giorno.Nutrimento costante: Usa un terreno ricco e aggiungi del concime organico per orto.Sostegni forti: Inserisci un bastone nel terreno per sorreggere il fusto durante la crescita.Sfogliatura: Elimina i piccoli germogli ascellari (i 'femminelli') per dare forza ai frutti.Raccogliere un pomodoro maturo coltivato con le proprie mani cambia completamente il sapore della tua tavola."
],
[
'titolo' => 'Tendenze e piante da interno',
'sottotitolo' => "Giungle urbane: le migliori piante da appartamento per purificare l'aria di casa",
'testo' => "Le piante non sono semplici elementi d'arredo. Molte specie botaniche sono in grado di assorbire le tossine presenti negli spazi chiusi, migliorando la qualità dell'aria che respiriamo ogni giorno.Lo Spatafillo: Combatte i composti organici volatili e fiorisce facilmente anche all'ombra.L'Edera comune: Ottima per catturare le particelle di muffa sospese nell'aria.La Dracena: Perfetta per eliminare lo smog che entra dalle finestre di città.La Lingua di suocera: Produce ossigeno anche di notte, ideale per la camera da letto.Il Ficus Benjamina: Un vero e proprio filtro naturale contro il fumo e la formaldeide.Arredare con queste piante significa investire sulla propria salute e creare un'oasi di relax visivo.Se vuoi, posso personalizzare uno di questi testi. Fammi sapere se desideri:Cambiare la lunghezza dell'articoloFocalizzarti su un argomento specifico (es. potatura, piante grasse, idroponica)Adottare un tono di voce diverso (es. più ironico, più tecnico o accademico)",
],

];
foreach($arrayArticle as $article){
if ($title == $article['titolo']) {
    return view('articoli.paginaArticoli', ['article' => $article]);
}
}
}
}
