<style>
	.bt-maintenance-bar{background:#fff4d6;color:#4a3500;border-bottom:1px solid #e6c870;padding:.75rem 1rem;font:15px/1.4 system-ui,-apple-system,"Segoe UI",sans-serif;text-align:center}
	.bt-maintenance-bar p{margin:0}
	.bt-maintenance-bar a{color:inherit;font-weight:600;text-decoration:underline}
</style>
<div class="bt-maintenance-bar" role="status">
	<% if $HasMessage %>$MessageHtml<% end_if %>
	<% if $PageUrl %><p><a href="$PageUrl">$PageTitle</a></p><% end_if %>
</div>
