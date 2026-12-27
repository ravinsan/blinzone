<?php

use App\Http\Controllers\Web\AgentDiscoveryController;
use App\Http\Controllers\Web\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/services', [SiteController::class, 'services'])->name('services.index');
Route::get('/services/{serviceSlug}', [SiteController::class, 'serviceDetail'])->name('services.show');
Route::get('/search', [SiteController::class, 'search'])->name('search');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/faq', [SiteController::class, 'faq'])->name('faq');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::get('/privacy', [SiteController::class, 'privacy'])->name('privacy');
Route::get('/terms', [SiteController::class, 'terms'])->name('terms');
Route::get('/vendor-registration', [SiteController::class, 'vendorRegistration'])->name('vendor.registration');
Route::get('/thank-you', [SiteController::class, 'thankYou'])->name('thank-you');
Route::get('factory-construction', [SiteController::class, 'factoryConstruction'])->name('factory-construction');
Route::get('steel-fabrication', [SiteController::class, 'steelFabrication'])->name('steel-fabrication');
Route::get('boiler-repair-and-maintenance', [SiteController::class, 'boilerRepairAndMaintenance'])->name('boiler-repair-and-maintenance');

Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');

// Agent Discovery, RFC 9727 API Catalog, Search for Agents, ARD & Poppy
Route::get('/health', [AgentDiscoveryController::class, 'health'])->name('agent.health');
Route::get('/openapi.json', [AgentDiscoveryController::class, 'openApi'])->name('agent.openapi');
Route::get('/docs/api', [AgentDiscoveryController::class, 'apiDocs'])->name('agent.docs');
Route::prefix('.well-known')->group(function () {
    Route::get('/api-catalog', [AgentDiscoveryController::class, 'apiCatalog'])->name('agent.api-catalog');
    Route::get('/search', [AgentDiscoveryController::class, 'searchForAgents'])->name('agent.search');
    Route::get('/ard.json', [AgentDiscoveryController::class, 'ardCatalog'])->name('agent.ard');
    Route::get('/ai-catalog.json', [AgentDiscoveryController::class, 'ardCatalog'])->name('agent.ai-catalog');
    Route::get('/poppy.json', [AgentDiscoveryController::class, 'poppy'])->name('agent.poppy');
    Route::get('/agent-skills/index.json', [AgentDiscoveryController::class, 'agentSkillsIndex'])->name('agent.skills-index');
    Route::get('/agent-skills/{skill}/SKILL.md', [AgentDiscoveryController::class, 'agentSkillMarkdown'])->name('agent.skill-md');
    Route::get('/mcp/server-card.json', [AgentDiscoveryController::class, 'mcpServerCard'])->name('agent.mcp-card');
    Route::get('/agent-card.json', [AgentDiscoveryController::class, 'a2aAgentCard'])->name('agent.a2a-card');
});
Route::match(['POST', 'OPTIONS'], '/mcp', [AgentDiscoveryController::class, 'mcpEndpoint'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->name('agent.mcp');
Route::match(['POST', 'OPTIONS'], '/a2a', [AgentDiscoveryController::class, 'a2aEndpoint'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->name('agent.a2a');

// Web AJAX / Form endpoints (session + CSRF protected)
Route::prefix('web')->group(function () {
    Route::get('/states', [SiteController::class, 'webStates'])->name('web.states');
    Route::get('/cities/{stateId}', [SiteController::class, 'webCities'])->whereNumber('stateId')->name('web.cities');
    Route::post('/enquiry', [SiteController::class, 'webEnquiry'])->name('web.enquiry');
    Route::post('/vendor-registration', [SiteController::class, 'webVendorRegistration'])->name('web.vendor-registration');
});
