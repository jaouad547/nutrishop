<div class="language-switcher" style="display: flex; gap: 0.5rem; align-items: center;">
    <a href="{{ route('lang.switch', 'fr') }}" style="text-decoration: none; color: {{ app()->getLocale() == 'fr' ? 'var(--primary)' : 'var(--text-muted)' }}; font-weight: bold;">FR</a>
    <span style="color: var(--text-muted);">|</span>
    <a href="{{ route('lang.switch', 'en') }}" style="text-decoration: none; color: {{ app()->getLocale() == 'en' ? 'var(--primary)' : 'var(--text-muted)' }}; font-weight: bold;">EN</a>
</div>
