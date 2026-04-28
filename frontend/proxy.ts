import { NextResponse } from 'next/server';
import type { NextRequest } from 'next/server';

const protectedRoutes  = ['/dashboard', '/profile', '/settings'];
const publicOnlyRoutes = ['/login', '/register'];

export function proxy(request: NextRequest) {
  const token    = request.cookies.get('token')?.value;
  const pathname = request.nextUrl.pathname;

  const isProtected  = protectedRoutes.some(r => pathname.startsWith(r));
  const isPublicOnly = publicOnlyRoutes.some(r => pathname.startsWith(r));

  if (isProtected && !token) {
    return NextResponse.redirect(new URL('/login', request.url));
  }

  if (isPublicOnly && token) {
    return NextResponse.redirect(new URL('/dashboard', request.url));
  }

  return NextResponse.next();
}

export const config = {
  matcher: ['/dashboard/:path*', '/profile/:path*', '/login', '/register'],
};
