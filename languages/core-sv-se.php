<?php
/**
 * Change core WordPress strings using $overrides array.
 *
 * @author  Pressbooks <code@pressbooks.com>
 * @license GPLv3 (or any later version)
 * @see     l10n/namespace.php
 */

$overrides = [
	'My Sites' => 'Mina böcker',
	'Create a New Site' => 'Skapa en ny bok',
];

if ( \Pressbooks\Book::isBook() ) {
	$overrides['Visit site'] = 'Besök boken';
	$overrides['Visit Site'] = 'Besök boken';
	$overrides['Edit Site'] = 'Redigera boken';
	$overrides['You have used your space quota. Please delete files before uploading.'] = 'Tyvärr har du förbrukat hela din lagringskvot. Vill du ha mer utrymme? Uppgradera din bok.';
	$overrides['Delete Site'] = 'Ta bort boken';
	$overrides['Delete My Site'] = 'Ta bort min bok';
	$overrides['Delete My Site Permanently'] = 'Ta bort min bok permanent';
	$overrides['I\'m sure I want to permanently disable my site, and I am aware I can never get it back or use %s again.'] = 'Jag är säker på att jag vill inaktivera min bok permanent och är medveten om att jag aldrig kan återställa den eller använda %s igen.';
	$overrides['If you do not want to use your %s site any more, you can delete it using the form below. When you click <strong>Delete My Site Permanently</strong> you will be sent an email with a link in it. Click on this link to delete your site.'] = 'Om du inte längre vill använda din bok %s kan du ta bort den med formuläret nedan. När du klickar på <strong>Ta bort min bok permanent</strong> får du ett e-postmeddelande med en länk. Klicka på länken för att ta bort boken.';
	$overrides['Remember, once deleted your site cannot be restored.'] = 'Kom ihåg att boken inte kan återställas när den har tagits bort.';
	$overrides['Thank you. Please check your email for a link to confirm your action. Your site will not be deleted until this link is clicked.'] = 'Tack. Kontrollera din e-post och följ länken för att bekräfta åtgärden. Boken tas inte bort förrän du har klickat på länken.';
	$overrides['Thank you for using %s, your site has been deleted. Happy trails to you until we meet again.'] = 'Tack för att du har använt %s. Din bok har tagits bort.';
}

return $overrides;
