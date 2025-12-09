# Contributing to Libro de Novedades

¡Gracias por tu interés en contribuir! Este documento proporciona lineamientos para contribuir al proyecto.

## 📋 Tabla de Contenidos

- [Código de Conducta](#código-de-conducta)
- [¿Cómo puedo contribuir?](#cómo-puedo-contribuir)
- [Configuración del Entorno de Desarrollo](#configuración-del-entorno-de-desarrollo)
- [Guía de Estilo](#guía-de-estilo)
- [Proceso de Pull Request](#proceso-de-pull-request)

## Código de Conducta

Este proyecto adhiere a un código de conducta. Al participar, se espera que mantengas este código.

- Sé respetuoso y considerado
- Acepta la crítica constructiva
- Enfócate en lo mejor para la comunidad
- Muestra empatía hacia otros miembros

## ¿Cómo puedo contribuir?

### 🐛 Reportando Bugs

Antes de crear un reporte de bug, verifica que no exista un issue similar.

Al crear un bug report, incluye:

- **Título claro y descriptivo**
- **Pasos para reproducir el problema**
- **Comportamiento esperado vs actual**
- **Screenshots** si aplica
- **Información del entorno** (PHP, Node, OS, etc.)

### 💡 Sugiriendo Features

Los feature requests son bienvenidos. Abre un issue describiendo:

- El problema que resuelve
- La solución propuesta
- Alternativas consideradas

### 🔧 Pull Requests

1. Fork el repositorio
2. Crea una rama desde `main`: `git checkout -b feature/mi-feature`
3. Realiza tus cambios
4. Escribe o actualiza tests
5. Asegúrate de que los tests pasen
6. Commit con mensaje descriptivo
7. Push y abre un Pull Request

## Configuración del Entorno de Desarrollo

```bash
# Clonar tu fork
git clone https://github.com/TU_USUARIO/librodenovedades.git
cd librodenovedades

# Instalar dependencias
composer install
npm install

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Configurar base de datos en .env y migrar
php artisan migrate --seed

# Levantar entorno de desarrollo
composer dev
```

## Guía de Estilo

### PHP

- Seguimos **PSR-12** usando Laravel Pint
- Ejecuta `./vendor/bin/pint` antes de commit
- Usa type hints cuando sea posible
- Documenta métodos públicos con PHPDoc

```php
/**
 * Obtiene las noticias publicadas de una comunidad.
 *
 * @param  int  $communityId
 * @return \Illuminate\Database\Eloquent\Collection
 */
public function getPublishedNews(int $communityId): Collection
{
    return News::published()
        ->forCommunity($communityId)
        ->get();
}
```

### JavaScript/Vue

- Usa Composition API con `<script setup>`
- Componentes en PascalCase
- Props con validación de tipos
- Evita `any` en TypeScript

```vue
<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    news: {
        type: Object,
        required: true
    }
})

const isPublished = computed(() => props.news.is_published)
</script>
```

### Commits

Seguimos [Conventional Commits](https://www.conventionalcommits.org/):

```
feat: añadir sistema de etiquetas para noticias
fix: corregir error en contador de reacciones
docs: actualizar documentación de API
style: formatear código con Pint
refactor: extraer lógica de notificaciones a service
test: añadir tests para CommentController
chore: actualizar dependencias
```

### Testing

- Cobertura mínima: **80%**
- Usa Pest PHP para tests
- Nombra tests de forma descriptiva

```php
test('usuario puede crear noticia en comunidad donde es miembro', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();
    $community->members()->attach($user);

    actingAs($user)
        ->post(route('communities.news.store', $community), [
            'title' => 'Test News',
            'content' => 'Content'
        ])
        ->assertRedirect();

    expect(News::where('title', 'Test News')->exists())->toBeTrue();
});
```

## Proceso de Pull Request

1. **Actualiza tu rama** con la última versión de `main`
2. **Resuelve conflictos** si los hay
3. **Verifica que todo funcione**:
   ```bash
   ./vendor/bin/pint --test
   php artisan test
   npm run build
   ```
4. **Completa el template** del PR con:
   - Descripción del cambio
   - Issue relacionado (si aplica)
   - Screenshots (si hay cambios visuales)
   - Checklist de verificación

### Revisión de Código

- Un revisor aprobará el PR antes del merge
- Responde a los comentarios de forma constructiva
- Realiza los cambios solicitados en commits separados
- Una vez aprobado, el PR será mergeado

## 🏷️ Labels de Issues

| Label | Descripción |
|-------|-------------|
| `bug` | Algo no funciona correctamente |
| `feature` | Nueva funcionalidad |
| `enhancement` | Mejora a funcionalidad existente |
| `documentation` | Mejoras a documentación |
| `good first issue` | Ideal para nuevos contribuidores |
| `help wanted` | Se necesita ayuda de la comunidad |

## 📝 Notas Adicionales

- Los cambios grandes deben discutirse primero en un issue
- Mantén los PRs enfocados en un solo objetivo
- Actualiza la documentación si tu cambio lo requiere
- Sé paciente durante el proceso de revisión

---

¿Tienes preguntas? Abre un issue con el label `question`.

¡Gracias por contribuir! 🎉
