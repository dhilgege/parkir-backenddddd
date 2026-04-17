# Plan: Parking Backend API Application

## Project Overview
- **Project Name**: Parkir Backend API
- **Type**: RESTful API Backend (Laravel 13)
- **Purpose**: Backend untuk aplikasi parking yang akan disambungkan ke frontend
- **Target User**: Customer/Pengguna (end user)

## Requirements Summary
- **User Type**: Customer (Pengguna)
- **Features**:
  1. Booking Parkir (Reservation)
  2. Entry/Keluar Kendaraan (Vehicle Entry/Exit)
  3. Ketersediaan Slot (Slot Availability)
  4. Riwayat Parkir (Parking History)
- **Payment**: Tidak ada payment gateway

---

## Database Schema Design

### 1. ParkingLocation (Lahan Parkir)
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| name | string | Nama lokasi |
| address | text | Alamat |
| total_slots | integer | Total kapasitas |
| available_slots | integer | Slot tersedia |
| hourly_rate | decimal | Tarif per jam |
| open_time | time | Jam buka |
| close_time | time | Jam tutup |
| is_active | boolean | Status aktif |
| created_at, updated_at | timestamp | Timestamps |

### 2. ParkingSlot (Slot Parkir)
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| parking_location_id | bigint | FK ke ParkingLocation |
| slot_number | string | Nomor slot |
| floor | integer | Lantai (optional) |
| is_available | boolean | Status ketersediaan |
| created_at, updated_at | timestamp | Timestamps |

### 3. Vehicle (Kendaraan)
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK ke User (jika teregistrasi) |
| plate_number | string | Nomor plat |
| vehicle_type | enum | motor/mobil |
| brand | string | Merek (optional) |
| color | string | Warna (optional) |
| created_at, updated_at | timestamp | Timestamps |

### 4. Booking (Reservasi)
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK ke User |
| parking_location_id | bigint | FK ke ParkingLocation |
| slot_id | bigint | FK ke ParkingSlot |
| vehicle_id | bigint | FK ke Vehicle |
| booking_date | date | Tanggal booking |
| start_time | time | Jam mulai |
| end_time | time | Jam selesai (estimasi) |
| status | enum | pending/confirmed/completed/cancelled |
| booking_code | string | Kode unik booking |
| created_at, updated_at | timestamp | Timestamps |

### 5. ParkingTransaction (Transaksi Parkir)
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| booking_id | bigint | FK ke Booking (nullable) |
| vehicle_id | bigint | FK ke Vehicle |
| parking_location_id | bigint | FK ke ParkingLocation |
| slot_id | bigint | FK ke ParkingSlot |
| entry_time | timestamp | Jam masuk |
| exit_time | timestamp | Jam keluar (nullable) |
| duration_minutes | integer | Durasi (menit) |
| total_fee | decimal | Total biaya |
| status | enum | active/completed |
| created_at, updated_at | timestamp | Timestamps |

### 6. ParkingHistory (Riwayat - untuk user)
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK ke User |
| parking_transaction_id | bigint | FK ke ParkingTransaction |
| created_at, updated_at | timestamp | Timestamps |

---

## API Endpoints Design

### Auth (menggunakan Laravel Sanctum)
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/auth/register | Registrasi user baru |
| POST | /api/auth/login | Login user |
| POST | /api/auth/logout | Logout user |
| GET | /api/auth/me | Get current user |

### Parking Locations
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/locations | List semua lokasi |
| GET | /api/locations/{id} | Detail lokasi |
| GET | /api/locations/{id}/slots | Get slots di lokasi |

### Slot Availability
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/slots/available | Get semua slot tersedia |
| GET | /api/slots/available?location_id={id} | Get slot tersedia per lokasi |

### Vehicle
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/vehicles | List kendaraan user |
| POST | /api/vehicles | Tambah kendaraan |
| PUT | /api/vehicles/{id} | Update kendaraan |
| DELETE | /api/vehicles/{id} | Hapus kendaraan |

### Booking
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/bookings | List booking user |
| POST | /api/bookings | Buat booking baru |
| GET | /api/bookings/{id} | Detail booking |
| PUT | /api/bookings/{id}/cancel | Cancel booking |

### Entry/Exit
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/entry | Input masuk kendaraan |
| POST | /api/exit | Input keluar kendaraan |
| GET | /api/transaction/active | Get transaksi aktif |

### Parking History
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/history | Riwayat parking user |

---

## Implementation Steps

### Step 1: Setup & Configuration
1. Install Laravel Sanctum untuk auth API
2. Setup API routes di routes/api.php
3. Configure CORS untuk frontend

### Step 2: Create Migrations
1. Create parking_locations table
2. Create parking_slots table
3. Create vehicles table
4. Create bookings table
5. Create parking_transactions table

### Step 3: Create Models & Relationships
1. Create semua model dengan relationship
2. Setup factory untuk testing

### Step 4: Create Controllers
1. AuthController
2. LocationController
3. SlotController
4. VehicleController
5. BookingController
6. TransactionController
7. HistoryController

### Step 5: Create API Resources
1. Create API Resource classes untuk response formatting

### Step 6: Create Service Layer
1. ParkingService untuk logic bisnis

### Step 7: Testing
1. Create feature tests untuk API endpoints

---

## Technical Stack
- **Framework**: Laravel 13
- **PHP Version**: 8.4+ (using Herd PHP 8.5)
- **Database**: SQLite (for development), MySQL/PostgreSQL (production ready)
- **Auth**: Laravel Sanctum (token-based)
- **API**: RESTful JSON API

## Acceptance Criteria
1. User dapat registrasi dan login
2. User dapat melihat daftar lokasi parkiran
3. User dapat melihat slot yang tersedia
4. User dapat melakukan booking
5. User dapat input masuk/keluar kendaraan
6. User dapat melihat riwayat parking
7. Semua API menggunakan JSON response
8. API di-protect dengan authentication (kecuali auth register/login)
