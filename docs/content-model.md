# Content model

The templates read these fields. Day 3 writes the blueprints to match. Field names are camelCase in templates and lowercase in content files (Kirby ignores case).

## Where things live

| List | Folder | Template | Own page? |
|---|---|---|---|
| Projects | `work/` | `project` | Yes |
| Clients | `clients/` | `client` | Yes |
| Wove Mind posts | `wove-mind/` | `post` | Yes |
| People | `people/` | `person` | Yes |
| Impact areas | `impact-areas/` | `impact-area` | Yes |
| Services | `services/` (labs, strategy, brand, digital) | `service` | Yes |
| Jobs | `jobs/` | `job` | Yes |
| Announcements | `announcements/` | `announcement` | No: goes to its link |
| Testimonials | `testimonials/` | `testimonial` | No: goes to its client |

## Shared fields

- `services`: tags, any of labs, strategy, brand, digital. The first is the card tag.
- `cover`: one image. Falls back to the page's first image.
- `date`: used for sorting, newest first.
- `contact` (pages, one person) and `contactPrompt`: the contact block. Falls back to the site's `contact` field.
- `statement`: the serif one-liner (the page `h1` on header pages). `intro`: the paragraph under it.

## By page type

- **Project:** `client` (page), `area` (page, else the client's), `summary` (card line), `intro`, `inShort`, `stats` (structure: figure, label), `wayHere`, `wayThrough`, `whatWeDid` (structure: label, title, text, image), `wayForward`, `testimonials` (pages), `highlights` (structure, up to four), `when`, `with`.
- **Client:** `area` (page, its main impact area: sets the colour), `statement`, `intro` ("In short"), `stats`, `testimonials`.
- **Impact area:** `colour` (one of public-services, circular-economy, data-privacy, arts-culture, education, mission-led, futures), `statement`, `intro`, `testimonials`.
- **Post:** `intro`, `text` (blocks), `author` (person page), `client` (page), `area` (page), `series` (name), `seriesColour` (lime, lilac, coral). The card style follows: no series gives the photo card, a series with a cover the series card, a series without a cover the text card.
- **Service:** `statement`, `intro`, `summary` (card line), `projectsHeading`, `help` (structure: label, title, text, image), `why`, `feature` (a post), `testimonials`.
- **Person:** `role`, `cover` (photo), `bio`.
- **People:** `statement`, `intro`, `studio`, `studioImage`.
- **Announcement:** `date`, `services`, `area` (page), `link`, `text`, `home` (toggle: show in Right now on Home).
- **Testimonial:** `quote`, `name` (name and role), `client` (page).
- **Job:** `date`, `summary`, `text` (blocks).
- **Home:** `statement`, `strapline`, `illustration`, `servicesStatement`, `testimonials`, `projectsStatement`, `projects` (pages, the first leads), `areasStatement`, `featuredArea`, `featuredProject`, `areaQuestion`, `postsStatement`, `posts`, `contactPrompt`.
- **Work:** `statement`, `intro`, `columns` (2 or 3). Filters: `?service=` and `?area=`.
- **Contact:** `statement`, `intro`, `details`, `enquiry_email`, `tender_email`.
