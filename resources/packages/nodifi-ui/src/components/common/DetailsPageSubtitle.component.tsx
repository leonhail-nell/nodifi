import { Stack, Typography } from '@mui/material';

export const DetailsPageSubtitle = ({ title, description }: { title?: string | null; description?: string | null }) => {
  if (!title && !description) {
    return null;
  }

  return (
    <Stack spacing={0.8} direction={'row'} alignItems={'center'} flexWrap={'wrap'}>
      {title && (
        <Typography variant="h6" sx={{ color: (theme) => theme.palette.text.secondary }}>
          {title}
        </Typography>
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
