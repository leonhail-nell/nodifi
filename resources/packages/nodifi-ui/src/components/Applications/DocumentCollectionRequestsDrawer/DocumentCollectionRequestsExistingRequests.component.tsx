import ContentCopyIcon from '@mui/icons-material/ContentCopy';
import { Box, Button, Stack, Tooltip, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { useParams } from 'react-router-dom';
import { useRevokeDocumentCollectionRequests } from '../../../hooks';
import { useNotifications } from '../../../providers';

interface DocumentCollectionRequestsExistingRequestProps {
  existingRequest: App.DocumentCollection.Data.Responses.ExistingRequestData;
  onReset?: () => void;
}

export const DocumentCollectionRequestsExistingRequests = ({
  existingRequest,
  onReset,
}: DocumentCollectionRequestsExistingRequestProps) => {
  const { application } = useParams();
  const [copiedValue, setCopiedValue] = useState<string>();
  const { addNotification } = useNotifications();
  const [revokeAccessId, setRevokeAccessId] = useState<number>();

  const { mutate: revokeDocumentCollectionRequests, isLoading: isLoadingRevokeDocumentCollectionRequests } =
    useRevokeDocumentCollectionRequests();

  const handleCopy = useCallback((text: string) => {
    navigator.clipboard.writeText(text);
    setCopiedValue(text);
    setTimeout(() => setCopiedValue(undefined), 1500);
  }, []);

  const handleReset = useCallback(() => {
    onReset?.();
  }, [onReset]);

  const handleRevokeAccess = useCallback(
    ({ id }: App.DocumentCollection.Data.Responses.ExistingRequestData) => {
      if (!application || !id) {
        return addNotification({
          title: 'Failed to revoke client document request.',
          severity: 'error',
        });
      }

      setRevokeAccessId(id);

      revokeDocumentCollectionRequests(
        {
          application,
          documentCollectionRequest: `${id}`,
        },
        {
          onSuccess: () => {
            handleReset();

            addNotification({
              title: 'Successfully revoked client document request.',
              severity: 'success',
            });
          },
        }
      );
    },
    [revokeDocumentCollectionRequests, application, handleReset, addNotification]
  );

  return (
    <Box p={2} bgcolor={(theme) => theme.palette.grey[50]} borderRadius={1}>
      <Typography variant="body2">Existing access</Typography>

      <Stack direction={'row'} alignItems={'center'} key={existingRequest.id} justifyContent={'space-between'}>
        <Stack flex={2} mr={2}>
          <Tooltip placement="top" open={copiedValue === existingRequest.link} title="Copied to clipboard">
            <Stack
              direction={'row'}
              alignItems={'center'}
              onClick={() => handleCopy(existingRequest.link)}
              sx={{ cursor: 'pointer' }}
            >
              <ContentCopyIcon color={'info'} fontSize={'small'} sx={{ mr: 1, mt: 0.5 }} />
              <Typography color="info" sx={{ wordBreak: 'break-all' }}>
                {existingRequest.link}
              </Typography>
            </Stack>
          </Tooltip>
        </Stack>
        <Button
          variant="text"
          color="error"
          disabled={isLoadingRevokeDocumentCollectionRequests && revokeAccessId === existingRequest.id}
          loading={isLoadingRevokeDocumentCollectionRequests && revokeAccessId === existingRequest.id}
          onClick={() => handleRevokeAccess(existingRequest)}
          data-dd-action-name="Revoke Document Collection Access"
        >
          Revoke Access
        </Button>
      </Stack>
    </Box>
  );
};
