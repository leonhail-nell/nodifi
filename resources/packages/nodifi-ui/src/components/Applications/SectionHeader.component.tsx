import EditOutlined from '@mui/icons-material/EditOutlined';
import { Box, Divider, IconButton, Stack, StackProps, Typography } from '@mui/material';
import { memo } from 'react';

interface SectionHeaderProps extends StackProps {
  title?: string;
  onEdit?: () => void;
}

export const SectionHeader = memo(({ title, onEdit, ...rest }: SectionHeaderProps) => {
  return (
    <Stack direction={'row'} spacing={2} {...rest}>
      <Box
        sx={{
          width: 14,
          height: '100%',
          bgcolor: 'primary.main',
        }}
      />
      <Stack spacing={1} width={'100%'} marginTop={1}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h3'}>{title}</Typography>

          {!!onEdit && (
            <IconButton onClick={onEdit} size={'small'}>
              <EditOutlined color={'info'} fontSize={'small'} />
            </IconButton>
          )}
        </Stack>
        <Divider />
      </Stack>
    </Stack>
  );
});
