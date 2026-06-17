import HomeClient from './HomeClient';

async function getInitialPosts() {
  try {
    const response = await fetch('http://app:8000/api/posts', {
      cache: 'no-store',
      headers: {
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      return [];
    }

    return response.json();
  } catch {
    return [];
  }
}

export default async function Home() {
  const initialPosts = await getInitialPosts();

  return <HomeClient initialPosts={initialPosts} />;
}
