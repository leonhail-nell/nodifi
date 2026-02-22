import LinkOff from '@mui/icons-material/LinkOff';
import OpenInNew from '@mui/icons-material/OpenInNew';
import { Box, Button, Stack, Typography } from '@mui/material';
import { formatAbn, formatAcn, formatPhoneWithPattern } from '@nodifi/utils';
import { format } from 'date-fns';
import { BaseDrawerSizes, DateFormat } from '../../constants';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';

type LinkedContactPreviewDrawerProps = {
  open: boolean;
  onClose: () => void;
  onUnlink: () => void;
  id?: string;
  isUnlinking?: boolean;
  type: 'individual' | 'organisation';
  name?: string;
  phone?: string;
  email?: string;
  dateOfBirth?: string;
  abn?: string;
  acn?: string;
  entityType?: string;
  entityName?: string;
  contactHref?: string;
};

export const LinkedContactPreviewDrawer = ({
  open,
  onClose,
  onUnlink,
  isUnlinking,
  type,
  id,
  name,
  phone,
  email,
  dateOfBirth,
  abn,
  acn,
  entityType,
  entityName,
  contactHref,
}: LinkedContactPreviewDrawerProps) => {
  return (
    <BaseDrawer
      open={open}
      title="Linked Contact"
      onClose={onClose}
      secondaryAction={{
        text: 'Close',
        onClick: onClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      size={BaseDrawerSizes.sm}
    >
      <Stack spacing={3}>
        <Stack spacing={1.5}>
          <Stack direction="row" justifyContent="space-between" alignItems="center">
            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} width={'100%'}>
              <Typography variant={'label'}>Contact Details</Typography>

              {id && (
                <Button
                  endIcon={<OpenInNew />}
                  color={'info'}
                  variant={'text'}
                  href={`/${type === 'organisation' ? 'organisations' : 'individuals'}/${id}`}
                  component={'a'}
                  target={'_blank'}
                  rel={'noopener noreferrer'}
                >
                  View Contact
                </Button>
              )}
            </Stack>

            {contactHref && (
              <Button
                href={contactHref}
                component={'a'}
                target={'_blank'}
                rel={'noopener noreferrer'}
                variant={'text'}
                color={'info'}
                endIcon={<OpenInNew color="info" fontSize="small" />}
              >
                View Contact
              </Button>
            )}
          </Stack>

          {type === 'organisation' && (
            <Box
              sx={(theme) => ({
                backgroundColor: theme.palette.grey[100],
                pl: 2,
                py: 1,
              })}
            >
              <Typography variant={'body2'} marginBottom={0.5} textTransform={'capitalize'}>
                {entityName || '-'}
              </Typography>

              <Stack spacing={0.5}>
                <Stack direction="row" spacing={1}>
                  <Typography flexBasis={150}>Entity Type:</Typography>

                  <Typography>{entityType || '-'}</Typography>
                </Stack>

                <Stack direction="row" spacing={1}>
                  <Typography flexBasis={150}>ABN:</Typography>

                  <Typography>{formatAbn(abn ?? '') || '-'}</Typography>
                </Stack>

                <Stack direction="row" spacing={1}>
                  <Typography flexBasis={150}>ACN:</Typography>

                  <Typography>{formatAcn(acn ?? '') || '-'}</Typography>
                </Stack>
              </Stack>
            </Box>
          )}

          {type === 'individual' && (
            <Box
              sx={(theme) => ({
                backgroundColor: theme.palette.grey[100],
                pl: 2,
                py: 1,
              })}
            >
              <Typography variant={'body2'} marginBottom={0.5} textTransform={'capitalize'}>
                {name || '-'}
              </Typography>

              <Stack spacing={0.5}>
                <Stack direction="row" spacing={1}>
                  <Typography flexBasis={150}>Date of birth:</Typography>

                  <Typography>{dateOfBirth ? format(dateOfBirth, DateFormat.DAY_MONTH_YEAR) : '-'}</Typography>
                </Stack>

                <Stack direction="row" spacing={1}>
                  <Typography flexBasis={150}>Phone:</Typography>

                  <Typography>{formatPhoneWithPattern(phone) || '-'}</Typography>
                </Stack>

                <Stack direction="row" spacing={1}>
                  <Typography flexBasis={150}>Email:</Typography>

                  <Typography>{email || '-'}</Typography>
                </Stack>
              </Stack>
            </Box>
          )}
        </Stack>

        <Stack direction="row" justifyContent="space-between" alignItems="center">
          <Typography variant={'body2'}>Unlink Contact</Typography>

          <Button
            variant="contained"
            startIcon={<LinkOff />}
            onClick={onUnlink}
            loading={isUnlinking}
            disabled={isUnlinking}
          >
            Unlink Contact
          </Button>
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
