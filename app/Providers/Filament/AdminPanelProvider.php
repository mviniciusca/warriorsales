<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->collapsibleNavigationGroups(false)
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Purple,
            ])
            ->navigationGroups([
                'Shop',
                'Orders',
                'Layout',
                'Marketing',
                'Customers',
                'Settings',
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Shop')
                    ->collapsible(false)
                    ->icon('heroicon-o-shopping-cart'),
                NavigationGroup::make()
                    ->label('Customers')
                    ->collapsible(false)
                    ->icon('heroicon-o-users'),
                NavigationGroup::make()
                    ->label('Orders')
                    ->collapsible(false)
                    ->icon('heroicon-o-clipboard-check'),
                NavigationGroup::make()
                    ->label('Layout')
                    ->collapsible(false)
                    ->icon('heroicon-o-view-grid'),
                NavigationGroup::make()
                    ->label('Marketing')
                    ->collapsible(false)
                    ->icon('heroicon-o-lightning-bolt'),
                NavigationGroup::make()
                    ->label('Settings')
                    ->collapsible(false)
                    ->icon('heroicon-o-cog'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
