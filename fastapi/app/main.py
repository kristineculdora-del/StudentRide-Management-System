from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from app.database import get_connection

app = FastAPI(
    title="StudentRide API",
    description="Python API Backend for StudentRide",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


@app.get("/")
def home():
    return {
        "message": "StudentRide Python API is running!"
    }


@app.get("/health")
def health():
    return {
        "status": "success",
        "message": "StudentRide API is working!"
    }


@app.get("/health/db")
def health_db():
    conn = None
    try:
        conn = get_connection()
        with conn.cursor() as cursor:
            cursor.execute("SHOW TABLES")
            rows = cursor.fetchall()
        tables = [list(row.values())[0] for row in rows]
        return {
            "status": "connected",
            "database": "studentride",
            "tables": tables,
        }
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc))
    finally:
        if conn is not None:
            conn.close()


@app.get("/api/v1/announcements")
def get_announcements(limit: int = 20):
    safe_limit = max(1, min(limit, 100))
    conn = None
    try:
        conn = get_connection()
        with conn.cursor() as cursor:
            cursor.execute("SELECT * FROM announcements LIMIT %s", (safe_limit,))
            rows = cursor.fetchall()
        return {
            "status": "success",
            "count": len(rows),
            "data": rows,
        }
    except Exception as exc:
        raise HTTPException(status_code=500, detail=str(exc))
    finally:
        if conn is not None:
            conn.close()