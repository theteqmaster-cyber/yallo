# Yallo - The AI Learning Buddy

Yallo is a kid-safe, lightweight AI learning buddy designed for budget Android devices and web browsers.

## 🚀 Setup Instructions

### 1. Environment Variables
I've created an `.env` file and added your Groq API key securely.
Do not share your `.env` file publicly.

### 2. Setting up Supabase (Database)
We have prepared a template (`db.php`) for you to connect to Supabase so you can store chat history. Follow these steps to finish setting it up:

1. Go to [Supabase](https://supabase.com/) and create an account / log in.
2. Click **New Project** and give it a name (e.g., "Yallo").
3. Wait for the database to provision.
4. Go to the **SQL Editor** on the left menu and run this code to create your table:

```sql
CREATE TABLE chat_history (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    user_id TEXT NOT NULL,
    message TEXT NOT NULL,
    reply TEXT NOT NULL,
    grade INTEGER NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT timezone('utc'::text, now()) NOT NULL
);
```

5. Go to **Project Settings** (the gear icon) > **API**.
6. Find your **Project URL** and **anon public key**.
7. Open the `.env` file in the Yallo project folder.
8. Paste the URL into `SUPABASE_URL` and the key into `SUPABASE_ANON_KEY`.

### 3. Running the App locally
You need a PHP server. If you have PHP installed on your Linux machine, you can run:
`php -S localhost:8000`
Then go to `http://localhost:8000/index.php` in your browser.

## Features Built
- Kid-friendly modern UI that feels like an app.
- Secure PHP Backend that protects the API Key.
- Context-aware system prompt dynamically adjusting to the child's grade (3-7).
- Fallback/Error handling.
- Parent PIN lock system template ready for when the database goes live.
