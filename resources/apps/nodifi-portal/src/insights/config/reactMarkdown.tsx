import { Box, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';
import { Components } from 'react-markdown';

export const markdownComponents: Components = {
  h1: ({ children }) => (
    <Typography variant="h4" component="h1" sx={{ mt: 2, mb: 2, fontFamily: 'Rubik' }}>
      {children}
    </Typography>
  ),
  h2: ({ children }) => (
    <Typography variant="h5" component="h2" sx={{ mt: 1.5, mb: 1.5, fontFamily: 'Rubik' }}>
      {children}
    </Typography>
  ),
  h3: ({ children }) => (
    <Typography variant="h6" component="h3" sx={{ mt: 1, mb: 1, fontFamily: 'Rubik' }}>
      {children}
    </Typography>
  ),
  p: ({ children }) => <Typography variant="body1">{children}</Typography>,
  ul: ({ children }) => (
    <Box component="ul" sx={{ pl: 3, mt: 0 }}>
      {children}
    </Box>
  ),
  ol: ({ children }) => (
    <Box component="ol" sx={{ pl: 3, mt: 0 }}>
      {children}
    </Box>
  ),
  li: ({ children }) => <Typography component="li">{children}</Typography>,
  strong: ({ children }) => <strong style={{ fontWeight: 600 }}>{children}</strong>,
  em: ({ children }) => <em>{children}</em>,
  code: ({ children }) => (
    <Box
      component="code"
      sx={{
        backgroundColor: grey[200],
        borderRadius: 1,
        fontFamily: 'monospace',
        lineHeight: 1,
        fontSize: '0.9em',
      }}
    >
      {children}
    </Box>
  ),
  pre: ({ children }) => (
    <Box
      component="pre"
      sx={{
        backgroundColor: grey[200],
        padding: 1.5,
        borderRadius: 1,
        overflow: 'auto',
        fontFamily: 'monospace',
      }}
    >
      {children}
    </Box>
  ),
  blockquote: ({ children }) => (
    <Box
      component="blockquote"
      sx={{
        backgroundColor: grey[200],
        borderLeft: '4px solid #4658CB',
        fontStyle: 'italic',
        p: 1,
      }}
    >
      {children}
    </Box>
  ),
};
