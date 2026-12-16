# Romani Compliance en Vercel (copia temporal)

Este repositorio ya trae lo necesario para desplegarse en Vercel sin tocar Hostinger:
`api/index.php` (entrada), `vercel.json` (rutas y runtime PHP), `.vercelignore`.
Todo el comportamiento especial de Vercel se activa solo con la variable `VERCEL`, que el
punto de entrada `api/index.php` define. En Hostinger nada cambia.

## 1. Poner el código en la cuenta de GitHub que está vinculada a Vercel (Butakia)

El repositorio es público, así que lo más simple es un fork:

1. Entrar a GitHub con la cuenta **Butakia**.
2. Abrir <https://github.com/romanicomplianceperu/romanicompliance> y pulsar **Fork**
   (desmarcar «Copy the main branch only» para traer también la rama
   `claude/romani-compliance-access-dcu948`, donde está esta preparación).
3. En Vercel: **Add New → Project → Import** el fork de Butakia.

## 2. Configuración del proyecto en Vercel

| Campo | Valor |
|---|---|
| Framework Preset | Other |
| Root Directory | (vacío: la raíz del repo) |
| Build Command | (vacío) |
| Output Directory | (vacío) |
| Production Branch | `claude/romani-compliance-access-dcu948` (o `main` después de fusionarla) |
| Project name | `romanicompliance` → queda en `romanicompliance.vercel.app` |

## 3. Servicios externos que necesita (Vercel no guarda datos)

1. **Base MySQL** accesible desde internet (TiDB Cloud Serverless, Aiven, Railway, PlanetScale…).
   - En Hostinger → phpMyAdmin → *Exportar* → SQL, e *Importar* ese archivo en la base nueva.
   - Sin la exportación la base queda vacía: las migraciones y los artículos/cursos incluidos en
     el código se crean solos, pero se pierden usuarios, cursos del panel, certificados, etc.
2. **Bucket S3 compatible con URL pública** (Cloudflare R2, Supabase Storage, AWS S3) para lo que se sube
   desde el sitio (portadas, archivos de lecciones, certificados, entregas).
   - Copiar a ese bucket los archivos de Hostinger: `public_html/storage/*` → carpeta `public/` del bucket y
     `laravel_app/storage/app/private/*` → carpeta `private/`.

## 4. Variables de entorno (Vercel → Settings → Environment Variables)

Ver `.env.vercel.example`. Las mínimas: `APP_KEY`, `APP_URL`, `DB_*`, `AWS_*`.

## 5. Límites de Vercel que afectan al sitio

- **Cuerpo de cada petición: 4,5 MB.** Por eso `DELIVERY_MAX_MB=4` en la casilla de entregas. Las subidas de lecciones
  desde el panel también quedan limitadas a ese tamaño.
- **Sistema de archivos de solo lectura** (solo `/tmp`, que se borra): se resolvió con el bucket y con la caché en base de datos.
- **Runtime PHP no oficial** (`vercel-php`, archivado): sin extensión GD. El QR de los certificados se genera en SVG.
- **Lista OFAC del buscador**: se descarga y reconstruye en `/tmp`; la primera búsqueda tras un arranque en frío puede tardar.
- **Inicio de sesión con Google**: requiere agregar `https://romanicompliance.vercel.app/...` como URI de redirección autorizada
  en Google Cloud y definir `GOOGLE_REDIRECT_URI`. Mientras no se haga, el ingreso con correo y contraseña funciona.

## 6. Base de datos PostgreSQL en Vercel (Neon)

La aplicación también corre sobre PostgreSQL (se corrigieron las migraciones y las consultas que eran solo de MySQL).
Con la integración de Neon conectada al proyecto, `api/index.php` detecta `DATABASE_URL` / `POSTGRES_URL` y usa esa base
para datos, sesiones y caché. Para dejarla lista una sola vez, desde `laravel_app/`:

```bash
DB_CONNECTION=pgsql DB_URL="<URL sin pool de Neon>" DB_SSLMODE=require php artisan migrate --force
# contenido incluido en el código (orden recomendado)
for s in TeamSeeder AcademicoSeeder AcademicoDerechoInformaticoSeeder AcademicoDerechoProcesalAdministrativoSeeder \
         AcademicoSemana2Seeder AcademicoInformaticoSemana3Seeder AcademicoMercantilSemana3Seeder \
         AcademicoInformaticoSemana6Seeder AcademicoSemana7Seeder AcademicoProcesalSemana8Seeder \
         SplaftDemoCourseSeeder AdditionalDemoCoursesSeeder InteractiveCourseSeeder EmbajadaLavadoActivosCourseSeeder \
         ArticlesDemoSeeder MatrizRiesgosLaftFintechSeeder ListasInternacionalesFtFpadmSeeder RedDigitalProjectSeeder; do
  DB_CONNECTION=pgsql DB_URL="<URL>" DB_SSLMODE=require php artisan db:seed --class=$s --force
done
```
