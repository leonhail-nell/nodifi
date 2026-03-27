import { Stack, Typography } from '@mui/material';
import { ReactNode } from 'react';

export interface DetailsPageSubtitleProps {
  title?: string | ReactNode;
  description?: string | null;
}

export const DetailsPageSubtitle = ({ title, description }: DetailsPageSubtitleProps) => {
  if (!title && !description) {
    return null;
  }

  return (
    <Stack spacing={0.8} direction={'row'} alignItems={'center'} flexWrap={'wrap'}>
      {typeof title === 'string' ? (
        <Typography variant="h6" sx={{ color: (theme) => theme.palette.text.secondary }}>
          {title}
        </Typography>
      ) : (
        title
      )}

      {description && (
        <Typography
          variant="h6"
          fontWeight={400}
          sx={{ color: (theme) => theme.palette.text.secondary, lineHeight: 0.5 }}
        >
          {description}
        </Typography>
      )}
    </Stack>
  );
};
