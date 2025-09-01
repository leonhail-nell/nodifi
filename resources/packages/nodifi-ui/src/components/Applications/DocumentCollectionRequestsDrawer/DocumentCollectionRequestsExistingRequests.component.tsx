import ContentCopyIcon from '@mui/icons-material/ContentCopy';
import {
  Box,
  Button,
  FormControlLabel,
  Radio,
  RadioGroup,
  RadioGroupProps,
  Stack,
  Tooltip,
  Typography,
} from '@mui/material';
import { useCallback, useState } from 'react';
import { useFormContext, useWatch } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useRevokeDocumentCollectionRequests } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { DocumentCollectionRequestsFormSchemaType } from '../../../schemas';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

export interface DocumentCollectionRequestsExistingRequestsProps extends RadioGroupProps {
  options: App.DocumentCollection.Data.Responses.ExistingRequestData[];
  onReset?: () => void;
  onChangeRequest?: (existingRequest: App.DocumentCollection.Data.Responses.ExistingRequestData | null) => void;
}

export const DocumentCollectionRequestsExistingRequests = ({
  options,
  onReset,
  onChangeRequest,
  ...rest
}: DocumentCollectionRequestsExistingRequestsProps) => {
  const { application } = useParams();
  const [copiedValue, setCopiedValue] = useState<string>();
  const { addNotification } = useNotifications();
  const { control, setValue } = useFormContext<DocumentCollectionRequestsFormSchemaType>();
  const [revokeAccessId, setRevokeAccessId] = useState<number>();

  const { mutate: revokeDocumentCollectionRequests, isLoading: isLoadingRevokeDocumentCollectionRequests } =
    useRevokeDocumentCollectionRequests();

  const [subjectsValue] = useWatch({
    control,
    name: ['subjects'],
  });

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
            onChangeRequest?.(null);

            addNotification({
              title: 'Successfully revoked client document request.',
              severity: 'success',
            });
          },
        }
      );
    },
    [revokeDocumentCollectionRequests, application, handleReset, onChangeRequest, addNotification]
  );

  const handleChangeExistingRequest = useCallback(
    (existingRequest: App.DocumentCollection.Data.Responses.ExistingRequestData | null) => {
      if (existingRequest) {
        subjectsValue.forEach((subject, index) => {
          const existingSubject = existingRequest.subjects.find((s) => s.id === subject.id);
          setValue(`subjects.${index}.requestedDocuments`, existingSubject ? existingSubject.requestedDocuments : []);
        });
      } else {
        handleReset();
      }

      onChangeRequest?.(existingRequest);
    },
    [onChangeRequest, setValue, handleReset, subjectsValue]
  );

  return (
    <Box p={2} bgcolor={(theme) => theme.palette.grey[50]} borderRadius={1}>
      <Typography variant="body2">Existing access</Typography>
      <FieldWrapper
        fieldId={'existingAccess'}
        fullWidth
        disableHelperText
        renderField={() => (
          <RadioGroup
            data-testid={'existing-access-radio-group'}
            onChange={(_, value) => {
              handleChangeExistingRequest(options.find((request) => request.id === parseInt(value)) ?? null);
            }}
            {...rest}
          >
            {options.map((request) => (
              <Stack direction={'row'} alignItems={'center'} key={request.id} justifyContent={'space-between'} pl={2}>
                <FormControlLabel value={request.id} control={<Radio />} label={''} />
                <Stack flex={2} mr={2}>
                  <Tooltip placement="top" open={copiedValue === request.link} title="Copied to clipboard">
                    <Stack
                      direction={'row'}
                      alignItems={'center'}
                      onClick={() => handleCopy(request.link)}
                      sx={{ cursor: 'pointer' }}
                    >
                      <Typography color="info" sx={{ wordBreak: 'break-all' }}>
                        {request.link}
                        <ContentCopyIcon color="info" fontSize="small" sx={{ ml: 1 }} />
                      </Typography>
                    </Stack>
                  </Tooltip>
                </Stack>
                <Button
                  variant="text"
                  color="error"
                  disabled={isLoadingRevokeDocumentCollectionRequests && revokeAccessId === request.id}
                  loading={isLoadingRevokeDocumentCollectionRequests && revokeAccessId === request.id}
                  onClick={() => handleRevokeAccess(request)}
                  data-dd-action-name="Revoke Document Collection Access"
                >
                  Revoke Access
                </Button>
              </Stack>
            ))}
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} pl={2}>
              <FormControlLabel value={''} control={<Radio />} label={''} />
              <Stack flex={1}>
                <Typography variant="small" color="textPrimary" fontWeight="strong">
                  New Request
                </Typography>
              </Stack>
            </Stack>
          </RadioGroup>
        )}
      />
    </Box>
  );
};
