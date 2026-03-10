import LaunchOutlined from '@mui/icons-material/LaunchOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import {
  Avatar,
  CircularProgress,
  Divider,
  IconButton,
  InputAdornment,
  ListItem,
  ListItemButton,
  ListItemText,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { useQueryClient } from '@tanstack/react-query';
import { useCallback, useState } from 'react';
import { useOnInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router-dom';
import { BaseDrawerSizes, Modal } from '../../constants';
import {
  useAddIntroducerToIndividual,
  useDebounce,
  useGetIntroducerApplicableIndividualsInfinite,
  useModal,
  useValidatedParams,
} from '../../hooks';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';

export const AddIntroducerDrawer = () => {
  const { organisation } = useValidatedParams('organisation');
  const [, close, isOpen] = useModal(Modal.AddIntroducerDrawer);
  const [filters, setFilters] = useState('');
  const debouncedFilter = useDebounce(filters, 500);
  const queryClient = useQueryClient();
  const navigate = useNavigate();

  const {
    items: introducers,
    isPending,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = useGetIntroducerApplicableIndividualsInfinite(organisation, debouncedFilter, 50, { throwOnError: false });

  const { mutate: addIntroducer, isPending: isSaving } = useAddIntroducerToIndividual();

  const handleAddIntroducer = useCallback(
    (individualId: string) => {
      addIntroducer(
        { individual: individualId, data: { organisationId: organisation } },
        {
          onSuccess: ({ id }) => {
            queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'introducers'] });
            close();
            navigate(paths.individuals.individual.introducer.introducer.edit.href(individualId, id));
          },
        }
      );
    },
    [addIntroducer, close, organisation, queryClient, navigate]
  );

  const fetchNextPageCallback = useCallback(() => {
    if (hasNextPage && !isFetchingNextPage && fetchNextPage) {
      fetchNextPage();
    }
  }, [fetchNextPage, hasNextPage, isFetchingNextPage]);

  const inViewRef = useOnInView((inView) => inView && fetchNextPageCallback());

  return (
    <BaseDrawer
      open={isOpen}
      title="Add Introducer"
      onClose={close}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
      disableContentPadding
      size={BaseDrawerSizes.lg}
    >
      <Stack spacing={2} height="100%">
        <Stack paddingX={3}>
          <TextField
            fullWidth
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
        <Stack flexGrow={1} overflow={'auto'}>
          <Divider />
          {isPending && (
            <Stack sx={{ px: 3, py: 4 }} alignItems={'center'} justifyContent={'center'}>
              <CircularProgress />
            </Stack>
          )}

          {!isPending &&
            introducers.map((introducer) => (
              <ListItem key={introducer.id} disablePadding divider>
                <ListItemButton onClick={() => handleAddIntroducer(introducer.id)} dense disabled={isSaving}>
                  <ListItemText>
                    <Stack direction={'row'} spacing={2} alignItems={'start'} justifyContent={'start'}>
                      <Avatar
                        variant="rounded"
                        sx={(theme) => ({
                          backgroundColor: theme.palette.green[50],
                          borderRadius: 4,
                        })}
                      >
                        <PersonOutlineOutlined color="success" />
                      </Avatar>
                      <Stack>
                        <Typography>{introducer.title}</Typography>
                        <Typography variant={'small'} color={'textSecondary'}>
                          {introducer.subtitles.join(' • ')}
                        </Typography>
                      </Stack>
                    </Stack>
                  </ListItemText>
                  <IconButton
                    color={'info'}
                    onClick={(e) => {
                      e.stopPropagation();
                      window.open(`/individuals/${introducer.id}`, '_blank');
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
