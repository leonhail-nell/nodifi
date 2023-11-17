import { ContentExplorer } from '@/components';
import { LENDER_RESOURCES_FOLDER_ID, LoadingStatus } from '@/constants';
import { useBoxToken } from '@/hooks';
import { KeyboardBackspaceOutlined } from '@mui/icons-material';
import { Box, CircularProgress, Container, IconButton, Stack, Typography } from '@mui/material';
import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export const BrokerHubBrokerResourcesPage = () => {
  const {
    getBoxToken: { data, status },
  } = useBoxToken({ folderId: LENDER_RESOURCES_FOLDER_ID });
  const navigate = useNavigate();

  const [boxToken, setBoxToken] = useState<string | null>(null);

  useEffect(() => {
    if (status === LoadingStatus.Loading) return;

    if (data) {
      setBoxToken(data.boxToken);
    }
  }, [status, data]);

  const boxSettings = {
    boxFolderId: LENDER_RESOURCES_FOLDER_ID,
    boxToken,
  };

  return (
    <Container>
      <Box sx={{ width: '100%', maxWidth: '1080px', margin: 'auto' }}>
        <Stack direction="column" sx={{ mb: 4 }}>
          <Stack direction="row" justifyContent={'space-between'}>
            <Typography variant="h1" sx={{ fontWeight: 700, letterSpacing: -1.5 }}>
              Broker Resources
            </Typography>
            <IconButton onClick={() => navigate(-1)}>
              <KeyboardBackspaceOutlined />
            </IconButton>
          </Stack>
          <Stack sx={{ py: 4 }}>{boxToken ? <ContentExplorer {...boxSettings} /> : <CircularProgress />}</Stack>
        </Stack>
      </Box>
    </Container>
  );
};
