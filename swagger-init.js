
window.onload = function() {
  // Build a system
  var url = window.location.search.match(/url=([^&]+)/);
  if (url && url.length > 1) {
    url = decodeURIComponent(url[1]);
  } else {
    url = window.location.origin;
  }
  var options = {
  "swaggerDoc": {
    "openapi": "3.0.0",
    "info": {
      "title": "Library API",
      "version": "1.0.0",
      "description": "\n## Sistem Perpustakaan Sederhana API\n\nREST API lengkap untuk manajemen perpustakaan digital dengan fitur:\n- **Autentikasi & Otorisasi** — JWT-based, role `member` & `admin`\n- **Manajemen Buku** — CRUD buku dengan pencarian & filter kategori\n- **Manajemen Anggota** — Pendaftaran, profil, status keanggotaan\n- **Peminjaman Buku** — Pinjam, kembalikan, histori peminjaman\n- **Denda Keterlambatan** — Kalkulasi otomatis & pembayaran denda\n- **Ulasan Buku** — Rating & komentar dari anggota\n\n### Alur Penggunaan\n1. Daftar akun via `POST /api/auth/register`\n2. Login via `POST /api/auth/login` → salin `accessToken`\n3. Klik **Authorize** → masukkan: `Bearer {accessToken}`\n4. Gunakan endpoint sesuai kebutuhan\n\n### Role Pengguna\n| Role | Akses |\n|------|-------|\n| **member** | Lihat buku, pinjam, kembalikan, review |\n| **admin** | Semua akses + kelola buku, anggota, denda |\n      ",
      "contact": {
        "name": "Library API Support",
        "email": "support@library.id"
      },
      "license": {
        "name": "MIT"
      }
    },
    "servers": [
      {
        "url": "https://library-api-lime.vercel.app",
        "description": "Production Server"
      }
    ],
    "components": {
      "securitySchemes": {
        "bearerAuth": {
          "type": "http",
          "scheme": "bearer",
          "bearerFormat": "JWT",
          "description": "Masukkan JWT token. Contoh: **Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...**"
        }
      },
      "schemas": {
        "SuccessResponse": {
          "type": "object",
          "properties": {
            "success": {
              "type": "boolean",
              "example": true
            },
            "message": {
              "type": "string",
              "example": "Operasi berhasil."
            },
            "data": {
              "type": "object"
            }
          }
        },
        "ErrorResponse": {
          "type": "object",
          "properties": {
            "success": {
              "type": "boolean",
              "example": false
            },
            "message": {
              "type": "string",
              "example": "Terjadi kesalahan."
            },
            "errors": {
              "type": "array",
              "items": {
                "type": "object",
                "properties": {
                  "field": {
                    "type": "string"
                  },
                  "message": {
                    "type": "string"
                  }
                }
              }
            }
          }
        },
        "Pagination": {
          "type": "object",
          "properties": {
            "total": {
              "type": "integer",
              "example": 50
            },
            "page": {
              "type": "integer",
              "example": 1
            },
            "limit": {
              "type": "integer",
              "example": 10
            },
            "totalPages": {
              "type": "integer",
              "example": 5
            },
            "hasNextPage": {
              "type": "boolean",
              "example": true
            },
            "hasPrevPage": {
              "type": "boolean",
              "example": false
            }
          }
        },
        "Book": {
          "type": "object",
          "required": [
            "title",
            "author",
            "isbn",
            "category",
            "totalCopies"
          ],
          "properties": {
            "_id": {
              "type": "string"
            },
            "title": {
              "type": "string",
              "example": "Laskar Pelangi"
            },
            "author": {
              "type": "string",
              "example": "Andrea Hirata"
            },
            "isbn": {
              "type": "string",
              "example": "978-979-1260-00-9"
            },
            "publisher": {
              "type": "string",
              "example": "Bentang Pustaka"
            },
            "publishYear": {
              "type": "integer",
              "example": 2005
            },
            "category": {
              "type": "string",
              "enum": [
                "fiksi",
                "nonfiksi",
                "sains",
                "teknologi",
                "sejarah",
                "biografi",
                "agama",
                "anak",
                "komik",
                "lainnya"
              ],
              "example": "fiksi"
            },
            "description": {
              "type": "string"
            },
            "coverImage": {
              "type": "string"
            },
            "pages": {
              "type": "integer",
              "example": 529
            },
            "totalCopies": {
              "type": "integer",
              "example": 5
            },
            "availableCopies": {
              "type": "integer",
              "example": 3
            },
            "location": {
              "type": "string",
              "example": "Rak A-12"
            },
            "rating": {
              "type": "number",
              "example": 4.8
            },
            "totalReviews": {
              "type": "integer",
              "example": 23
            },
            "isActive": {
              "type": "boolean",
              "default": true
            },
            "createdAt": {
              "type": "string",
              "format": "date-time"
            }
          }
        },
        "Fine": {
          "type": "object",
          "properties": {
            "_id": {
              "type": "string"
            },
            "fineCode": {
              "type": "string",
              "example": "FN-20241201-001"
            },
            "member": {
              "type": "string",
              "description": "ID anggota"
            },
            "loan": {
              "type": "string",
              "description": "ID peminjaman"
            },
            "amount": {
              "type": "number",
              "example": 5000,
              "description": "Total denda dalam rupiah"
            },
            "reason": {
              "type": "string",
              "enum": [
                "keterlambatan",
                "kerusakan",
                "kehilangan"
              ],
              "example": "keterlambatan"
            },
            "lateDays": {
              "type": "integer",
              "example": 5
            },
            "status": {
              "type": "string",
              "enum": [
                "unpaid",
                "paid"
              ],
              "default": "unpaid"
            },
            "paidAt": {
              "type": "string",
              "format": "date-time"
            },
            "paymentMethod": {
              "type": "string",
              "enum": [
                "tunai",
                "transfer",
                "lainnya"
              ]
            },
            "processedBy": {
              "type": "string",
              "description": "ID admin"
            },
            "notes": {
              "type": "string"
            }
          }
        },
        "Loan": {
          "type": "object",
          "properties": {
            "_id": {
              "type": "string"
            },
            "loanCode": {
              "type": "string",
              "example": "LN-20241201-001"
            },
            "member": {
              "type": "string",
              "description": "ID anggota"
            },
            "book": {
              "type": "string",
              "description": "ID buku"
            },
            "loanDate": {
              "type": "string",
              "format": "date",
              "example": "2024-12-01"
            },
            "dueDate": {
              "type": "string",
              "format": "date",
              "example": "2024-12-15",
              "description": "Batas waktu pengembalian (14 hari default)"
            },
            "returnDate": {
              "type": "string",
              "format": "date",
              "description": "Tanggal aktual pengembalian"
            },
            "status": {
              "type": "string",
              "enum": [
                "borrowed",
                "returned",
                "overdue",
                "lost"
              ],
              "default": "borrowed"
            },
            "lateDays": {
              "type": "integer",
              "example": 0,
              "description": "Jumlah hari keterlambatan"
            },
            "fineAmount": {
              "type": "number",
              "example": 0,
              "description": "Total denda (Rp 1.000/hari)"
            },
            "finePaid": {
              "type": "boolean",
              "default": false
            },
            "notes": {
              "type": "string"
            },
            "processedBy": {
              "type": "string",
              "description": "ID admin yang memproses"
            }
          }
        },
        "Review": {
          "type": "object",
          "required": [
            "book",
            "rating",
            "comment"
          ],
          "properties": {
            "_id": {
              "type": "string"
            },
            "book": {
              "type": "string",
              "description": "ID buku"
            },
            "member": {
              "type": "string",
              "description": "ID anggota"
            },
            "rating": {
              "type": "integer",
              "minimum": 1,
              "maximum": 5,
              "example": 5
            },
            "comment": {
              "type": "string",
              "example": "Buku yang sangat menginspirasi!"
            },
            "isVisible": {
              "type": "boolean",
              "default": true
            },
            "createdAt": {
              "type": "string",
              "format": "date-time"
            }
          }
        },
        "User": {
          "type": "object",
          "properties": {
            "_id": {
              "type": "string"
            },
            "name": {
              "type": "string",
              "example": "Andi Pratama"
            },
            "email": {
              "type": "string",
              "format": "email",
              "example": "andi@example.com"
            },
            "phone": {
              "type": "string",
              "example": "081234567890"
            },
            "role": {
              "type": "string",
              "enum": [
                "member",
                "admin"
              ],
              "default": "member"
            },
            "memberCode": {
              "type": "string",
              "example": "MBR-001"
            },
            "address": {
              "type": "string",
              "example": "Jl. Merdeka No. 1",
              "Jakarta": null
            },
            "isActive": {
              "type": "boolean",
              "default": true
            },
            "maxBorrowLimit": {
              "type": "integer",
              "example": 3,
              "description": "Maks buku dipinjam bersamaan"
            },
            "totalBorrowed": {
              "type": "integer",
              "example": 12
            },
            "createdAt": {
              "type": "string",
              "format": "date-time"
            }
          }
        }
      }
    },
    "tags": [
      {
        "name": "Auth",
        "description": "Autentikasi pengguna"
      },
      {
        "name": "Books",
        "description": "Manajemen koleksi buku"
      },
      {
        "name": "Members",
        "description": "Manajemen anggota perpustakaan"
      },
      {
        "name": "Loans",
        "description": "Peminjaman & pengembalian buku"
      },
      {
        "name": "Fines",
        "description": "Manajemen denda keterlambatan"
      },
      {
        "name": "Reviews",
        "description": "Ulasan & rating buku"
      }
    ],
    "paths": {
      "/api/auth/register": {
        "post": {
          "summary": "Daftar akun anggota baru",
          "tags": [
            "Auth"
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "name",
                    "email",
                    "password"
                  ],
                  "properties": {
                    "name": {
                      "type": "string",
                      "example": "Andi Pratama"
                    },
                    "email": {
                      "type": "string",
                      "format": "email",
                      "example": "andi@example.com"
                    },
                    "password": {
                      "type": "string",
                      "minLength": 6,
                      "example": "rahasia123"
                    },
                    "phone": {
                      "type": "string",
                      "example": "081234567890"
                    },
                    "address": {
                      "type": "string",
                      "example": "Jl. Merdeka No. 1, Jakarta"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "201": {
              "description": "Registrasi berhasil, token dikembalikan"
            },
            "400": {
              "description": "Email sudah terdaftar atau validasi gagal"
            }
          }
        }
      },
      "/api/auth/login": {
        "post": {
          "summary": "Login dan dapatkan access token",
          "tags": [
            "Auth"
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "email",
                    "password"
                  ],
                  "properties": {
                    "email": {
                      "type": "string",
                      "format": "email",
                      "example": "andi@example.com"
                    },
                    "password": {
                      "type": "string",
                      "example": "rahasia123"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "200": {
              "description": "Login berhasil, kembalikan user + accessToken + refreshToken"
            },
            "401": {
              "description": "Email atau password salah"
            }
          }
        }
      },
      "/api/auth/me": {
        "get": {
          "summary": "Ambil data akun yang sedang login",
          "tags": [
            "Auth"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "responses": {
            "200": {
              "description": "Data profil pengguna"
            },
            "401": {
              "description": "Tidak terautentikasi"
            }
          }
        }
      },
      "/api/auth/refresh": {
        "post": {
          "summary": "Perbarui access token menggunakan refresh token",
          "tags": [
            "Auth"
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "refreshToken"
                  ],
                  "properties": {
                    "refreshToken": {
                      "type": "string"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "200": {
              "description": "Token baru berhasil digenerate"
            },
            "401": {
              "description": "Refresh token tidak valid atau kadaluarsa"
            }
          }
        }
      },
      "/api/auth/logout": {
        "post": {
          "summary": "Logout (invalidasi refresh token)",
          "tags": [
            "Auth"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "responses": {
            "200": {
              "description": "Logout berhasil"
            }
          }
        }
      },
      "/api/auth/update-password": {
        "put": {
          "summary": "Ganti password akun sendiri",
          "tags": [
            "Auth"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "currentPassword",
                    "newPassword"
                  ],
                  "properties": {
                    "currentPassword": {
                      "type": "string",
                      "example": "rahasia123"
                    },
                    "newPassword": {
                      "type": "string",
                      "minLength": 6,
                      "example": "passwordbaru456"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "200": {
              "description": "Password berhasil diperbarui"
            },
            "400": {
              "description": "Password lama tidak sesuai"
            }
          }
        }
      },
      "/api/books": {
        "get": {
          "summary": "Ambil semua buku dengan filter & pencarian",
          "tags": [
            "Books"
          ],
          "parameters": [
            {
              "in": "query",
              "name": "page",
              "schema": {
                "type": "integer",
                "default": 1
              }
            },
            {
              "in": "query",
              "name": "limit",
              "schema": {
                "type": "integer",
                "default": 10
              }
            },
            {
              "in": "query",
              "name": "category",
              "schema": {
                "type": "string",
                "enum": [
                  "fiksi",
                  "nonfiksi",
                  "sains",
                  "teknologi",
                  "sejarah",
                  "biografi",
                  "agama",
                  "anak",
                  "komik",
                  "lainnya"
                ]
              }
            },
            {
              "in": "query",
              "name": "author",
              "schema": {
                "type": "string"
              },
              "description": "Filter berdasarkan nama penulis (partial match)"
            },
            {
              "in": "query",
              "name": "available",
              "schema": {
                "type": "boolean"
              },
              "description": "Filter hanya buku yang tersedia"
            },
            {
              "in": "query",
              "name": "search",
              "schema": {
                "type": "string"
              },
              "description": "Cari berdasarkan judul, penulis, atau ISBN"
            },
            {
              "in": "query",
              "name": "sort",
              "schema": {
                "type": "string"
              },
              "description": "Contoh: rating:desc atau title:asc"
            }
          ],
          "responses": {
            "200": {
              "description": "Daftar buku beserta pagination"
            }
          }
        },
        "post": {
          "summary": "Tambah buku baru ke koleksi (Admin)",
          "tags": [
            "Books"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "title",
                    "author",
                    "isbn",
                    "category",
                    "totalCopies"
                  ],
                  "properties": {
                    "title": {
                      "type": "string",
                      "example": "Bumi Manusia"
                    },
                    "author": {
                      "type": "string",
                      "example": "Pramoedya Ananta Toer"
                    },
                    "isbn": {
                      "type": "string",
                      "example": "978-979-979-000-1"
                    },
                    "publisher": {
                      "type": "string",
                      "example": "Hasta Mitra"
                    },
                    "publishYear": {
                      "type": "integer",
                      "example": 1980
                    },
                    "category": {
                      "type": "string",
                      "enum": [
                        "fiksi",
                        "nonfiksi",
                        "sains",
                        "teknologi",
                        "sejarah",
                        "biografi",
                        "agama",
                        "anak",
                        "komik",
                        "lainnya"
                      ]
                    },
                    "description": {
                      "type": "string"
                    },
                    "pages": {
                      "type": "integer",
                      "example": 535
                    },
                    "totalCopies": {
                      "type": "integer",
                      "example": 3
                    },
                    "location": {
                      "type": "string",
                      "example": "Rak B-05"
                    },
                    "coverImage": {
                      "type": "string"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "201": {
              "description": "Buku berhasil ditambahkan"
            },
            "403": {
              "description": "Hanya admin"
            }
          }
        }
      },
      "/api/books/categories": {
        "get": {
          "summary": "Ambil statistik jumlah buku per kategori",
          "tags": [
            "Books"
          ],
          "responses": {
            "200": {
              "description": "Daftar kategori beserta jumlah total dan tersedia"
            }
          }
        }
      },
      "/api/books/{id}": {
        "get": {
          "summary": "Ambil detail buku beserta info ketersediaan",
          "tags": [
            "Books"
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Detail buku",
              "content": {
                "application/json": {
                  "schema": {
                    "type": "object",
                    "properties": {
                      "data": {
                        "type": "object",
                        "properties": {
                          "book": {
                            "$ref": "#/components/schemas/Book"
                          }
                        }
                      }
                    }
                  }
                }
              }
            },
            "404": {
              "description": "Buku tidak ditemukan"
            }
          }
        },
        "put": {
          "summary": "Update data buku (Admin)",
          "tags": [
            "Books"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "requestBody": {
            "content": {
              "application/json": {
                "schema": {
                  "$ref": "#/components/schemas/Book"
                }
              }
            }
          },
          "responses": {
            "200": {
              "description": "Buku berhasil diperbarui"
            }
          }
        },
        "delete": {
          "summary": "Hapus buku (soft delete, Admin)",
          "tags": [
            "Books"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Buku berhasil dihapus"
            },
            "400": {
              "description": "Buku masih dipinjam, tidak bisa dihapus"
            }
          }
        }
      },
      "/api/fines": {
        "get": {
          "summary": "Ambil daftar denda (member=milik sendiri, admin=semua)",
          "tags": [
            "Fines"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "query",
              "name": "page",
              "schema": {
                "type": "integer",
                "default": 1
              }
            },
            {
              "in": "query",
              "name": "limit",
              "schema": {
                "type": "integer",
                "default": 10
              }
            },
            {
              "in": "query",
              "name": "status",
              "schema": {
                "type": "string",
                "enum": [
                  "unpaid",
                  "paid"
                ]
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Daftar denda"
            }
          }
        },
        "post": {
          "summary": "Buat denda manual (Admin) — untuk kerusakan/kehilangan",
          "tags": [
            "Fines"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "loanId",
                    "amount",
                    "reason"
                  ],
                  "properties": {
                    "loanId": {
                      "type": "string",
                      "description": "ID peminjaman terkait"
                    },
                    "amount": {
                      "type": "number",
                      "example": 50000
                    },
                    "reason": {
                      "type": "string",
                      "enum": [
                        "keterlambatan",
                        "kerusakan",
                        "kehilangan"
                      ],
                      "example": "kerusakan"
                    },
                    "notes": {
                      "type": "string",
                      "example": "Halaman 10-15 robek"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "201": {
              "description": "Denda berhasil dibuat"
            }
          }
        }
      },
      "/api/fines/stats": {
        "get": {
          "summary": "Statistik total denda (Admin)",
          "tags": [
            "Fines"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "responses": {
            "200": {
              "description": "Statistik unpaid vs paid beserta total nominal"
            }
          }
        }
      },
      "/api/fines/{id}": {
        "get": {
          "summary": "Ambil detail denda",
          "tags": [
            "Fines"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Detail denda lengkap dengan info peminjaman",
              "content": {
                "application/json": {
                  "schema": {
                    "type": "object",
                    "properties": {
                      "data": {
                        "type": "object",
                        "properties": {
                          "fine": {
                            "$ref": "#/components/schemas/Fine"
                          }
                        }
                      }
                    }
                  }
                }
              }
            }
          }
        }
      },
      "/api/fines/{id}/pay": {
        "put": {
          "summary": "Bayar denda",
          "tags": [
            "Fines"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "paymentMethod"
                  ],
                  "properties": {
                    "paymentMethod": {
                      "type": "string",
                      "enum": [
                        "tunai",
                        "transfer",
                        "lainnya"
                      ],
                      "example": "tunai"
                    },
                    "notes": {
                      "type": "string",
                      "example": "Dibayar tunai di kasir"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "200": {
              "description": "Denda berhasil dibayar"
            },
            "400": {
              "description": "Denda sudah dibayar"
            }
          }
        }
      },
      "/api/loans": {
        "get": {
          "summary": "Ambil daftar peminjaman (member=milik sendiri, admin=semua)",
          "tags": [
            "Loans"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "query",
              "name": "page",
              "schema": {
                "type": "integer",
                "default": 1
              }
            },
            {
              "in": "query",
              "name": "limit",
              "schema": {
                "type": "integer",
                "default": 10
              }
            },
            {
              "in": "query",
              "name": "status",
              "schema": {
                "type": "string",
                "enum": [
                  "borrowed",
                  "returned",
                  "overdue",
                  "lost"
                ]
              }
            },
            {
              "in": "query",
              "name": "memberId",
              "schema": {
                "type": "string"
              },
              "description": "Filter berdasarkan anggota (khusus Admin)"
            }
          ],
          "responses": {
            "200": {
              "description": "Daftar peminjaman"
            }
          }
        }
      },
      "/api/loans/overdue": {
        "get": {
          "summary": "Ambil semua peminjaman yang terlambat (Admin)",
          "tags": [
            "Loans"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "query",
              "name": "page",
              "schema": {
                "type": "integer",
                "default": 1
              }
            },
            {
              "in": "query",
              "name": "limit",
              "schema": {
                "type": "integer",
                "default": 10
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Daftar peminjaman terlambat beserta estimasi denda"
            }
          }
        }
      },
      "/api/loans/history": {
        "get": {
          "summary": "Riwayat peminjaman anggota",
          "tags": [
            "Loans"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "query",
              "name": "page",
              "schema": {
                "type": "integer",
                "default": 1
              }
            },
            {
              "in": "query",
              "name": "limit",
              "schema": {
                "type": "integer",
                "default": 10
              }
            },
            {
              "in": "query",
              "name": "memberId",
              "schema": {
                "type": "string"
              },
              "description": "ID anggota tertentu (Admin saja)"
            }
          ],
          "responses": {
            "200": {
              "description": "Riwayat peminjaman"
            }
          }
        }
      },
      "/api/loans/{id}": {
        "get": {
          "summary": "Ambil detail satu peminjaman",
          "tags": [
            "Loans"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Detail peminjaman",
              "content": {
                "application/json": {
                  "schema": {
                    "type": "object",
                    "properties": {
                      "data": {
                        "type": "object",
                        "properties": {
                          "loan": {
                            "$ref": "#/components/schemas/Loan"
                          }
                        }
                      }
                    }
                  }
                }
              }
            },
            "404": {
              "description": "Peminjaman tidak ditemukan"
            }
          }
        }
      },
      "/api/loans/borrow": {
        "post": {
          "summary": "Pinjam buku (durasi 14 hari, denda Rp1.000/hari terlambat)",
          "tags": [
            "Loans"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "bookId"
                  ],
                  "properties": {
                    "bookId": {
                      "type": "string",
                      "description": "ID buku yang ingin dipinjam"
                    },
                    "memberId": {
                      "type": "string",
                      "description": "ID anggota (Admin saja, jika kosong pakai akun sendiri)"
                    },
                    "notes": {
                      "type": "string",
                      "example": "Tolong bungkus bukunya"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "201": {
              "description": "Buku berhasil dipinjam, berisi info batas waktu pengembalian"
            },
            "400": {
              "description": "Buku tidak tersedia / limit pinjam tercapai / ada denda belum dibayar"
            }
          }
        }
      },
      "/api/loans/{id}/return": {
        "put": {
          "summary": "Kembalikan buku (otomatis hitung denda jika terlambat)",
          "tags": [
            "Loans"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              },
              "description": "ID peminjaman"
            }
          ],
          "responses": {
            "200": {
              "description": "Buku berhasil dikembalikan. Jika terlambat, denda otomatis dibuat."
            },
            "400": {
              "description": "Peminjaman sudah dikembalikan"
            }
          }
        }
      },
      "/api/members/dashboard": {
        "get": {
          "summary": "Ambil statistik dashboard perpustakaan (Admin)",
          "tags": [
            "Members"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "responses": {
            "200": {
              "description": "Statistik lengkap — buku, anggota, peminjaman, denda, buku populer",
              "content": {
                "application/json": {
                  "schema": {
                    "type": "object",
                    "properties": {
                      "data": {
                        "type": "object",
                        "properties": {
                          "stats": {
                            "type": "object",
                            "properties": {
                              "totalBooks": {
                                "type": "integer"
                              },
                              "totalMembers": {
                                "type": "integer"
                              },
                              "totalLoans": {
                                "type": "integer"
                              },
                              "activeLoans": {
                                "type": "integer"
                              },
                              "overdueLoans": {
                                "type": "integer"
                              },
                              "unpaidFineCount": {
                                "type": "integer"
                              },
                              "unpaidFineAmount": {
                                "type": "number"
                              }
                            }
                          },
                          "popularBooks": {
                            "type": "array"
                          },
                          "recentLoans": {
                            "type": "array"
                          }
                        }
                      }
                    }
                  }
                }
              }
            }
          }
        }
      },
      "/api/members/profile": {
        "put": {
          "summary": "Update profil anggota yang sedang login",
          "tags": [
            "Members"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "requestBody": {
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "properties": {
                    "name": {
                      "type": "string"
                    },
                    "phone": {
                      "type": "string"
                    },
                    "address": {
                      "type": "string"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "200": {
              "description": "Profil berhasil diperbarui"
            }
          }
        }
      },
      "/api/members": {
        "get": {
          "summary": "Ambil semua anggota (Admin)",
          "tags": [
            "Members"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "query",
              "name": "page",
              "schema": {
                "type": "integer",
                "default": 1
              }
            },
            {
              "in": "query",
              "name": "limit",
              "schema": {
                "type": "integer",
                "default": 10
              }
            },
            {
              "in": "query",
              "name": "search",
              "schema": {
                "type": "string"
              },
              "description": "Cari berdasarkan nama, email, kode anggota, atau telepon"
            },
            {
              "in": "query",
              "name": "isActive",
              "schema": {
                "type": "boolean"
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Daftar anggota"
            }
          }
        }
      },
      "/api/members/{id}": {
        "get": {
          "summary": "Ambil detail anggota beserta statistik peminjaman & denda (Admin)",
          "tags": [
            "Members"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Detail anggota + stats aktif pinjaman & denda"
            }
          }
        },
        "put": {
          "summary": "Update status/limit peminjaman anggota (Admin)",
          "tags": [
            "Members"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "requestBody": {
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "properties": {
                    "isActive": {
                      "type": "boolean"
                    },
                    "maxBorrowLimit": {
                      "type": "integer",
                      "example": 5
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "200": {
              "description": "Anggota berhasil diperbarui"
            }
          }
        }
      },
      "/api/reviews": {
        "get": {
          "summary": "Ambil semua ulasan (filter by buku opsional)",
          "tags": [
            "Reviews"
          ],
          "parameters": [
            {
              "in": "query",
              "name": "page",
              "schema": {
                "type": "integer",
                "default": 1
              }
            },
            {
              "in": "query",
              "name": "limit",
              "schema": {
                "type": "integer",
                "default": 10
              }
            },
            {
              "in": "query",
              "name": "bookId",
              "schema": {
                "type": "string"
              },
              "description": "Filter ulasan untuk buku tertentu"
            }
          ],
          "responses": {
            "200": {
              "description": "Daftar ulasan"
            }
          }
        },
        "post": {
          "summary": "Buat ulasan buku (hanya untuk buku yang pernah dipinjam & dikembalikan)",
          "tags": [
            "Reviews"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "requestBody": {
            "required": true,
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "required": [
                    "bookId",
                    "rating",
                    "comment"
                  ],
                  "properties": {
                    "bookId": {
                      "type": "string"
                    },
                    "rating": {
                      "type": "integer",
                      "minimum": 1,
                      "maximum": 5,
                      "example": 4
                    },
                    "comment": {
                      "type": "string",
                      "minLength": 5,
                      "example": "Buku yang sangat menarik dan penuh inspirasi."
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "201": {
              "description": "Ulasan berhasil ditambahkan, rating buku otomatis diperbarui"
            },
            "400": {
              "description": "Buku belum pernah dipinjam/dikembalikan, atau sudah pernah diulas"
            }
          }
        }
      },
      "/api/reviews/{id}": {
        "put": {
          "summary": "Perbarui ulasan sendiri",
          "tags": [
            "Reviews"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "requestBody": {
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "properties": {
                    "rating": {
                      "type": "integer",
                      "minimum": 1,
                      "maximum": 5
                    },
                    "comment": {
                      "type": "string"
                    }
                  }
                }
              }
            }
          },
          "responses": {
            "200": {
              "description": "Ulasan berhasil diperbarui"
            }
          }
        },
        "delete": {
          "summary": "Hapus ulasan (pemilik atau admin)",
          "tags": [
            "Reviews"
          ],
          "security": [
            {
              "bearerAuth": []
            }
          ],
          "parameters": [
            {
              "in": "path",
              "name": "id",
              "required": true,
              "schema": {
                "type": "string"
              }
            }
          ],
          "responses": {
            "200": {
              "description": "Ulasan berhasil dihapus, rating buku otomatis diperbarui"
            }
          }
        }
      }
    }
  },
  "customOptions": {
    "persistAuthorization": true,
    "displayRequestDuration": true,
    "filter": true,
    "tagsSorter": "alpha"
  }
};
  url = options.swaggerUrl || url
  var urls = options.swaggerUrls
  var customOptions = options.customOptions
  var spec1 = options.swaggerDoc
  var swaggerOptions = {
    spec: spec1,
    url: url,
    urls: urls,
    dom_id: '#swagger-ui',
    deepLinking: true,
    presets: [
      SwaggerUIBundle.presets.apis,
      SwaggerUIStandalonePreset
    ],
    plugins: [
      SwaggerUIBundle.plugins.DownloadUrl
    ],
    layout: "StandaloneLayout"
  }
  for (var attrname in customOptions) {
    swaggerOptions[attrname] = customOptions[attrname];
  }
  var ui = SwaggerUIBundle(swaggerOptions)

  if (customOptions.oauth) {
    ui.initOAuth(customOptions.oauth)
  }

  if (customOptions.preauthorizeApiKey) {
    const key = customOptions.preauthorizeApiKey.authDefinitionKey;
    const value = customOptions.preauthorizeApiKey.apiKeyValue;
    if (!!key && !!value) {
      const pid = setInterval(() => {
        const authorized = ui.preauthorizeApiKey(key, value);
        if(!!authorized) clearInterval(pid);
      }, 500)

    }
  }

  if (customOptions.authAction) {
    ui.authActions.authorize(customOptions.authAction)
  }

  window.ui = ui
}
