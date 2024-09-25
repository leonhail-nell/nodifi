import { EditOutlined } from '@mui/icons-material';
import { Box, Divider, IconButton, Stack, Typography } from '@mui/material';
import { memo } from 'react';

export const SectionHeader = memo(
  ({ title, showEditButton = false, onEdit }: { title: string; showEditButton?: boolean; onEdit?: () => void }) => {
    return (
      <Stack direction={'row'} spacing={2}>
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

            {showEditButton && (
              <IconButton onClick={onEdit} size={'small'}>
                <EditOutlined color={'info'} fontSize={'small'} />
              </IconButton>
            )}
          </Stack>
          <Divider />
        </Stack>
      </Stack>
    );
  }
);
