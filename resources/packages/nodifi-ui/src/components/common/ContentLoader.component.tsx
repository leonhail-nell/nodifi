import { CircularProgress, Stack } from '@mui/material';

interface ContentLoaderProps {
  isLoading: boolean;
}

export const ContentLoader = ({ isLoading = false, ...rest }: ContentLoaderProps) => {
  if (!isLoading) return null;

  return (
    <Stack height={'100%'} justifyContent={'center'} alignItems={'center'} data-testid={'content-loader'}>
      <CircularProgress {...rest} />
    </Stack>
  );
};
