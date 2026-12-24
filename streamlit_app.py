import os

import streamlit as st


def get_laravel_url() -> str:
    try:
        return str(st.secrets["LARAVEL_URL"]).strip()
    except (KeyError, FileNotFoundError):
        return os.getenv("LARAVEL_URL", "").strip()


laravel_url = get_laravel_url()

if laravel_url:
    st.components.v1.iframe(laravel_url, height=900, scrolling=True)
else:
    st.title("Mon application")
    st.write("Configurez LARAVEL_URL pour afficher le site client.")
