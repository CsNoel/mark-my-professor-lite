CREATE TABLE "users"
(
    "id"          INTEGER,
    "neptunId"    TEXT NOT NULL UNIQUE,
    "type"        TEXT NOT NULL,
    "password"    TEXT NOT NULL,
    "email"       TEXT NOT NULL UNIQUE,
    "name"        TEXT NOT NULL,
    "username"    TEXT UNIQUE,
    "imagePath"   TEXT,
    "faculty"     TEXT,
    "major"       TEXT,
    "phonenumber" TEXT,
    PRIMARY KEY ("id" AUTOINCREMENT)
)