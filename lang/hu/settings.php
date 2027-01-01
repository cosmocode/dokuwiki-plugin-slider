<?php

/**
 * @license    GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * 
 * @author Marina Vladi <deldadam@gmail.com>
 * @author Szíjártó Levente Pál <szijartoleventepal@gmail.com>
 */
$lang['width']                 = 'Betöltendő képek mérete. A képek ezzel a mérettel kerülnek letöltésre, a nagyításuk vagy kicsinyítésük a böngészőben történik.';

// general settings
$lang['mode']                = 'Diák közötti áttűnés típusa';
$lang['infiniteLoop']        = 'A Következő gomb megnyomása az utolsó dián visszatér az elsőre és fordítva';
$lang['hideControlOnEnd']    = 'A Következő gomb elrejtése az utolsó dián és az Előző gomb elrejtése az első dián egy HTML-osztállyal. Csak akkor lép érvénybe, ha az „infiniteLoop” beállítás hamis';
$lang['speed']               = 'Diák áttűnési időtartama (milliszekundumban megadva)';
$lang['easing']              = "Az áttűnések során használt animációs görbe. CSS-áttűnések esetén a transition-timing-function attribútum értékének megadása is szükséges. Egyéb esetben számos lehetőségért használható a „plugins/jquery.easing.1.3.js”.
További információ: <a href='http://gsgd.co.uk/sandbox/jquery/easing/' target='_blank'>gsgd.co.uk/sandbox/jquery/easing/</a>. Lehetőségek: CSS esetén: „linear”, „ease”, „ease-in”, „ease-out”, „ease-in-out”, „cubic-bezier(n,n,n,n)'”; egyéb esetben: „swing”, „linear”";
$lang['slideMargin']         = 'Diák közötti térköz';
$lang['startSlide']          = 'Kezdő dia sorszáma (nullával kezdődő számozással)';
$lang['randomStart']         = 'Kezdés véletlenszerű dián';
$lang['captions']            = 'Képleírások megjelenítése a képek „title” attribútuma alapján';
$lang['ticker']              = 'Diák folyamatos görgetése, mint egy futószöveget. A sebesség az áttűnési időtartamtól függ. A „slider.speed” attribútumot „slider.speed × diák száma” értékre javasolt beállítani';
$lang['tickerHover']         = 'Görgetés szüneteltetése, ha az egérkurzor rámutat a diavetítőre. Megjegyzés: CSS-áttűnések használata mellett NEM működik!';
$lang['adaptiveHeight']      = 'A diavetítő magasságának megváltoztatása minden egyes dia alapján';
$lang['adaptiveHeightSpeed'] = 'Magasságváltoztatás sebessége (milliszekundumban megadva). Csak akkor lép érvénybe, ha az „adaptiveHeight” beállítás igaz';
$lang['video']               = 'A diavetítés tartalmazhat videót. Ehhez a „plugins/jquery.fitvids.js” használata is szükséges.
További információ: http://fitvidsjs.com/';
$lang['useCSS']              = 'CSS-áttűnések használata a magasságváltoztatáshoz (hardveres gyorsítással). Ha ez hamis, akkor a jQuery animate() függvénye lesz használatba véve.';
$lang['preloadImages']       = "„all”: minden dia betöltése a vetítés megkezdése előtt. „visible”: csak a vetítés elején látható diák betöltése a vetítés megkezdése előtt. A „visible” beállítás javasolt, ha minden dia méretei megegyezőek";
$lang['responsive']          = 'A diavetítő méretváltoztatásának engedélyezése. Megegyező szélességű diák esetén hasznos.';

// pager
$lang['pager']                 = 'Diaszám megjelenítése';
$lang['pagerType']             = '„full”: oldalszámhivatkozások automatikus létrehozása. „short”: „1 / 5” stílusú oldalszámozás megjelenítése';
$lang['pagerShortSeparator']   = 'A „short” oldalszámozás elválasztókaraktere';

// controls
$lang['controls']            = 'Előző és Következő gombok megjelenítése';
$lang['nextText']            = 'A Következő gomb mellett megjelenő szöveg';
$lang['prevText']            = 'Az Előző gomb mellett megjelenő szöveg';
$lang['autoControls']        = 'Lejátszás és Megállítás gombok megjelenítése';
$lang['startText']           = 'A Lejátszás gomb mellett megjelenő szöveg';
$lang['stopText']            = 'A Megállítás gomb mellett megjelenő szöveg';
$lang['autoControlsCombine'] = 'Csak a Megállítás gomb megjelenítése lejátszás közben és fordítva';

// auto
$lang['auto']          = 'Automatikus lapozás a diák között';
$lang['pause']         = 'Automatikus lapozások között eltelt idő (milliszekundumban megadva)';
$lang['autoStart']     = 'Diavetítés automatikus indítása';
$lang['autoDirection'] = 'Automatikus lapozás iránya';
$lang['autoHover']     = 'Automatikus lapozás szüneteltetése, ha az egérkurzor rámutat a diavetítőre';
$lang['autoDelay']     = 'Az első automatikus lapozás előtt eltelt idő (milliszekundumban megadva)';

// carousel
$lang['minSlides']  = 'Egyszerre megjelenítendő diák minimális száma. A diák automatikusan kisebbre lesznek méretezve, ha a a diavetítő túl kicsi.';
$lang['maxSlides']  = 'Egyszerre megjelenítendő diák maximális száma. A diák automatikusan nagyobbra lesznek méretezve, ha a a diavetítő túl nagy.';
$lang['moveSlides'] = 'Az egyszerre lapozandó diák száma. Nagyobb/egyenlő, mint minSlides és kisebb/egyenlő, mint maxSlides. Nulla (alapértelmezés) esetén a legközelebbi maradék nélküli osztható szám lesz felhasználva.';
$lang['slideWidth'] = 'Diaszélesség. Több egyszerre megjelenítendő vízszintes dia használata mellett kötelező!';

// touch
$lang['touchEnabled']         = 'Lapozás csúsztatással érintőképernyőn';
$lang['swipeThreshold']       = 'A lapozáshoz megkövetelt csúsztatás mérete (képpontokban megadva). Csak akkor lép érvénybe, ha a „touchEnabled” beállítás igaz';
$lang['oneToOneTouch']        = 'Az ujj csúszásának pontos követése (nem elhalványulásos áttűnés esetén)';
$lang['preventDefaultSwipeX'] = 'A lap vízszintes görgetésének megakadályozása a diavetítőn';
$lang['preventDefaultSwipeY'] = 'A lap függőleges görgetésének megakadályozása a diavetítőn';
