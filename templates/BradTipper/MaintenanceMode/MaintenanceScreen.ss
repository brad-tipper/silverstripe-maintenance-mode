<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="robots" content="noindex" />
	<title>$SiteTitle</title>
	<style>
		html,body{height:100%;margin:0}
		body{display:flex;align-items:center;justify-content:center;background:#f4f5f7;color:#1c2330;font:17px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif}
		main{max-width:34rem;margin:1.5rem;padding:2rem;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.12)}
		h1{margin:0 0 1rem;font-size:1.4rem}
		p{margin:0 0 .75rem}
		a{color:inherit}
	</style>
</head>
<body>
	<main>
		<h1>$SiteTitle</h1>
		<% if $HasMessage %>$MessageHtml<% end_if %>
	</main>
</body>
</html>
