import './globals.css';

export const metadata = {
  title: 'Lucid Journal',
  description: 'Clarify my thoughts, one day at a time.',
};

export default function RootLayout({ children }) {
  return (
    <html lang="en">
      <body>{children}</body>
    </html>
  );
}
