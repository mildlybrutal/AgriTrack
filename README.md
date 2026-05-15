# AgriTrack

AgriTrack is a Laravel and Inertia React application for agriculture department officers to digitize farmer profiles, land parcels, and beneficiary scheme registrations. It replaces manual registers with searchable officer-managed records for farmers, land holdings, government schemes, applications, and documents.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run dev
```

For Laravel Sail with PostgreSQL, use:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm run dev
```

Default login:

- Email: `admin@agri.gov.in`
- Password: `password`

## How To Use The Website

This system is designed for agriculture officers. Farmers do not log in directly; officers maintain records on their behalf.

Recommended day-to-day workflow:

1. Sign in as an officer and open the dashboard to review totals and recent applications.
2. Create or search a farmer record.
3. Add one or more land parcels under that farmer.
4. Create or review available schemes.
5. Register a scheme application by selecting farmer, scheme, and land parcel.
6. Upload supporting documents (Aadhaar, land record, bank proof, etc.).
7. Move application status through `pending` -> `under_review` -> `approved/rejected` -> `disbursed`.
8. Use filters and search in list pages to track district/category/status-level progress.

## Features

- Officer authentication through the Laravel starter auth stack
- Farmer profile CRUD with soft deletes and optional photo upload
- Land parcel CRUD under farmer context
- Scheme CRUD with active/inactive filtering
- Scheme application tracking with status updates
- Scheme document upload and deletion
- Dashboard aggregates for farmers, land area, schemes, applications, status, category, and district coverage

## Route Guide (What Goes Where)

All operational routes are protected by authentication and live under `/dashboard` for core modules.

- `GET /dashboard` -> Dashboard stats overview.

- Farmers
- `GET /dashboard/farmers` -> List/search/filter farmers.
- `GET /dashboard/farmers/create` -> New farmer form.
- `POST /dashboard/farmers` -> Save new farmer.
- `GET /dashboard/farmers/{farmer}` -> Farmer details (profile, land parcels, applications).
- `GET /dashboard/farmers/{farmer}/edit` -> Edit farmer details.
- `PUT|PATCH /dashboard/farmers/{farmer}` -> Update farmer.
- `DELETE /dashboard/farmers/{farmer}` -> Soft delete farmer.

- Land Parcels
- `GET /dashboard/farmers/{farmer}/land-parcels/create` -> Add land parcel for a farmer.
- `POST /dashboard/farmers/{farmer}/land-parcels` -> Save new land parcel.
- `GET /dashboard/land-parcels/{landParcel}/edit` -> Edit land parcel.
- `PUT /dashboard/land-parcels/{landParcel}` -> Update land parcel.
- `DELETE /dashboard/land-parcels/{landParcel}` -> Delete land parcel.

- Schemes
- `GET /dashboard/schemes` -> List schemes.
- `GET /dashboard/schemes/create` -> New scheme form.
- `POST /dashboard/schemes` -> Save new scheme.
- `GET /dashboard/schemes/{scheme}` -> Scheme details + related applications.
- `GET /dashboard/schemes/{scheme}/edit` -> Edit scheme.
- `PUT|PATCH /dashboard/schemes/{scheme}` -> Update scheme.
- `DELETE /dashboard/schemes/{scheme}` -> Soft delete scheme.

- Applications
- `GET /dashboard/applications` -> List/filter applications.
- `GET /dashboard/applications/create` -> New application form.
- `POST /dashboard/applications` -> Save new application.
- `GET /dashboard/applications/{application}` -> Application detail page.
- `PUT /dashboard/applications/{application}/status` -> Update application status/remarks.
- `DELETE /dashboard/applications/{application}` -> Delete application.
- `POST /dashboard/applications/{application}/documents` -> Upload application document.
- `DELETE /dashboard/documents/{document}` -> Delete uploaded document.

- Settings & Account
- `GET /settings/profile` -> Edit profile information.
- `PATCH /settings/profile` -> Save profile changes.
- `DELETE /settings/profile` -> Delete account.
- `GET /settings/security` -> Security settings.
- `PUT /settings/password` -> Change password.

## Schema

```text
users
  id
  name, email, password

farmers
  id, farmer_code, full_name, father_name, date_of_birth, gender, category
  mobile, aadhaar_number, email, photo
  address_village, address_taluka, address_district, address_state, address_pincode
  bank_account_number, bank_ifsc, bank_name, is_active, created_by
  soft deletes

land_parcels
  id, farmer_id, survey_number, subdivision, village, taluka, district, state
  area_acres, land_type, ownership_type, soil_type, water_source, crop_season
  current_crop, remarks, created_by
  soft deletes

schemes
  id, scheme_code, name, description, department, eligibility_criteria
  benefit_amount, benefit_type, application_start_date, application_end_date
  is_active, created_by
  soft deletes

scheme_applications
  id, application_number, farmer_id, scheme_id, land_parcel_id
  applied_date, status, status_remarks, benefit_disbursed_amount, disbursed_date
  processed_by, created_by
  soft deletes

scheme_documents
  id, scheme_application_id, document_type, file_path, uploaded_by
```

## Useful Commands

```bash
# Run full test suite
php artisan test --compact

# Run in Sail
./vendor/bin/sail artisan test --compact

# Rebuild DB with seed data
./vendor/bin/sail artisan migrate:fresh --seed
```
