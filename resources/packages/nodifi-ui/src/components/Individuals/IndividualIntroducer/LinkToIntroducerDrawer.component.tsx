import LaunchOutlined from '@mui/icons-material/LaunchOutlined';
import LinkOutlined from '@mui/icons-material/LinkOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import {
  CircularProgress,
  Divider,
  IconButton,
  InputAdornment,
  ListItem,
  ListItemButton,
  ListItemText,
  Radio,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { individuals as individualPaths } from '@nodifi/paths/shared/individuals.paths';
import { useCallback, useState } from 'react';
import { useOnInView } from 'react-intersection-observer';
import { useNavigate, useParams } from 'react-router';
import { BaseDrawerSizes, Modal } from '../../../constants';
import {
  useAddIntroducerToIndividual,
  useDebounce,
  useGetIntroducerApplicableOrganisationsInfinite,
  useModal,
} from '../../../hooks';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';

export const LinkToIntroducerDrawer = () => {
  const { individual } = useParams();
  const [, close, isOpen] = useModal(Modal.LinkToIntroducerDrawer);
  const [filters, setFilters] = useState('');
  const debouncedFilters = useDebounce(filters, 500);
  const [selectedContact, setSelectedContact] = useState<string | null>(null);
  const navigate = useNavigate();

  const {
    items: introducers,
    isPending,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = useGetIntroducerApplicableOrganisationsInfinite(individual, debouncedFilters, 50, { throwOnError: false });

  const fetchNextPageCallback = useCallback(() => {
    if (hasNextPage && !isFetchingNextPage && fetchNextPage) {
      fetchNextPage();
    }
  }, [fetchNextPage, hasNextPage, isFetchingNextPage]);

  const inViewRef = useOnInView((inView) => inView && fetchNextPageCallback());

  const { mutateAsync: addIntroducer, isPending: isSaving } = useAddIntroducerToIndividual();

  const handleClose = useCallback(() => {
    setFilters('');
    setSelectedContact(null);
    close();
  }, [close]);

  const handleSave = useCallback(() => {
    if (individual && selectedContact) {
      addIntroducer(
        { individual, data: { organisationId: selectedContact } },
        {
          onSuccess: (data) => {
            handleClose();
            navigate(individualPaths.individuals.individual.introducer.introducer.edit.href(individual, data.id));
          },
        }
      );
    }
  }, [addIntroducer, handleClose, navigate, individual, selectedContact]);

  return (
    <BaseDrawer
      open={isOpen}
      title="Link to Introducer"
      onClose={handleClose}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
      }}
      primaryAction={{
        text: 'Link Introducer',
        onClick: handleSave,
        buttonProps: {
          disabled: !selectedContact,
          loading: isSaving,
          startIcon: <LinkOutlined />,
        },
      }}
      disableContentPadding
      size={BaseDrawerSizes.lg}
    >
      <Stack spacing={2} height="100%">
        <Stack paddingX={3}>
          <TextField
            fullWidth
            placeholder=""
            value={filters}
            onChange={(e) => setFilters(e.target.value)}
            slotProps={{
              input: {
                startAdornment: (
                  <InputAdornment position={'start'}>
                    <SearchOutlined sx={{ color: 'text.secondary' }} />
                  </InputAdornment>
                ),
              },
            }}
          />
        </Stack>
        <Stack sx={{ height: 'calc(100vh - 250px)', overflowY: 'auto' }}>
          <Divider />
          {isPending && (
            <Stack sx={{ px: 3, py: 4 }} alignItems={'center'} justifyContent={'center'}>
              <CircularProgress />
            </Stack>
          )}
          {!isPending &&
            introducers.map((contact) => (
              <ListItem key={contact.id} disablePadding divider>
                <ListItemButton
                  onClick={() => setSelectedContact(contact.id)}
                  dense
                  sx={{ paddingX: 2.5, paddingY: 1 }}
                >
                  <Radio
                    edge="start"
                    checked={selectedContact === contact.id}
                    value={contact.id}
                    tabIndex={-1}
                    disableRipple
                  />
                  <ListItemText>
                    <Stack direction={'row'} spacing={2} alignItems={'start'} justifyContent={'start'}>
                      <Stack>
                        <Typography>{contact.title}</Typography>
                        <Typography variant={'small'} color={'textSecondary'}>
                          {contact.subtitles.length > 0 ? contact.subtitles.join(' • ') : ''}
                        </Typography>
                      </Stack>
                    </Stack>
                  </ListItemText>
                  <IconButton
                    color={'info'}
                    onClick={(e) => {
                      e.stopPropagation();
                      window.open(`/organisations/${contact.id}`, '_blank');
                    }}
                  >
                    <LaunchOutlined fontSize={'small'} />
                  </IconButton>
                </ListItemButton>
              </ListItem>
            ))}
          {!isPending && !introducers.length && (
            <Stack sx={{ px: 3, py: 4 }} alignItems={'center'}>
              <Typography color={'text.secondary'}>No results returned.</Typography>
            </Stack>
          )}
          {isFetchingNextPage && (
            <Stack sx={{ px: 3, py: 2 }} alignItems={'center'}>
              <CircularProgress size={24} />
            </Stack>
          )}
          {hasNextPage && <Divider ref={inViewRef} />}
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
