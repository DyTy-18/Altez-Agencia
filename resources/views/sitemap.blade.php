{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ config('altez.sitio') }}/</loc><changefreq>monthly</changefreq><priority>1.0</priority></url>
@foreach ($servicios as $servicio)
    <url><loc>{{ config('altez.sitio') }}/servicios/{{ $servicio['slug'] }}</loc><changefreq>monthly</changefreq><priority>0.8</priority></url>
@endforeach
</urlset>
