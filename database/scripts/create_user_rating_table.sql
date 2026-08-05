CREATE TABLE "user_ratings"
(
    "id"           INTEGER,
    "authorId"     INTEGER,
    "ratedId"      INTEGER NOT NULL,
    "text"         TEXT    NOT NULL,
    "requirements" INTEGER NOT NULL,
    "helpfullness" INTEGER NOT NULL,
    "preparedness" INTEGER NOT NULL,
    "presentation" INTEGER NOT NULL,
    FOREIGN KEY ("authorId") REFERENCES "users" ("id"),
    FOREIGN KEY ("ratedId") REFERENCES "users" ("id"),
    PRIMARY KEY ("id" AUTOINCREMENT)
);