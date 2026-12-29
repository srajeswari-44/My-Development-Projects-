const execSync = require("child_process").execSync;
const lastCommitCommand = "git rev-parse HEAD";

const securityHeaders = [
  {
    key: 'X-Frame-Options',
    value: 'SAMEORIGIN'
  },
  {
    key: 'Content-Security-Policy',
    value: 'frame-ancestors \'none\''
  },
  {
    key: 'X-Content-Type-Options',
    value: 'nosniff'
  },
  {
    key: 'X-Permitted-Cross-Domain-Policies',
    value: 'none'
  },
  {
    key: 'X-XSS-Protection',
    value: '0'
  },
  {
    key: 'Cache-Control',
    value: 'private, no-cache, no-store, must-revalidate'
  },
  {
    key: 'Strict-Transport-Security',
    value: 'max-age=15552000; preload'
  },
  {
    key: 'Referrer-Policy',
    value: 'same-origin'
  }
];

const nextConfig = {
  async rewrites() {
    return [{ source: '/api/:path*', destination: '/gras2/:path*' }]
  },
  
  generateBuildId: async () => {
    return execSync(lastCommitCommand).toString().trim();
  },
  
  reactStrictMode: false,
  poweredByHeader: false,
  

  transpilePackages: [
    'react-bootstrap',
    'react-pdf',
    'pdfjs-dist',
    '@heroicons/react',
    'classnames'
  ],
  
  async headers() {
    return [
      {
        source: '/(.*)',
        headers: securityHeaders,
      },
    ]
  },
  
 
  images: {
  remotePatterns: [
    {
      protocol: "https",
      hostname: "image.shutterstock.com",
      pathname: "/**",
    },
    {
      protocol: "https",
      hostname: "console.cloudinary.com",
      pathname: "/**",
    },
  ],
},

  webpack: (config, { isServer, webpack }) => {
    config.module.rules.push({
      test: /\.m?js$/,
      type: 'javascript/auto',
      resolve: {
        fullySpecified: false,
      },
    });
    
    config.plugins.push(
      new webpack.DefinePlugin({
        'import.meta': {
          url: 'undefined',
          env: 'undefined',
        },
      })
    );
    
    if (isServer) {
      config.resolve.alias = {
        ...config.resolve.alias,
        canvas: false,
        'pdfjs-dist/legacy/build/pdf.worker.js': false,
      };
    }
    
    config.resolve.fallback = {
      ...config.resolve.fallback,
      fs: false,
      net: false,
      tls: false,
      crypto: false,
    };
    
    return config;
  },
};

module.exports = nextConfig;