import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Chip, Divider, Grid2 as Grid, Stack, Typography } from '@mui/material';
import { NodifiBrokerBibleEnumsApplicationType, TypeOfNodifiBrokerBibleEnumsApplicationType } from '@nodifi/types';
import { RadioButton, RadioButtonField } from '@nodifi/ui';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import z from 'zod';

type AiChatWelcomeScreenProps = {
  onChange?: (value: TypeOfNodifiBrokerBibleEnumsApplicationType) => void;
  defaultSelection: TypeOfNodifiBrokerBibleEnumsApplicationType;
};

export const AiChatWelcomeScreen = ({ defaultSelection, onChange }: AiChatWelcomeScreenProps) => {
  const { control, watch } = useForm({
    defaultValues: {
      type: defaultSelection,
      subType: NodifiBrokerBibleEnumsApplicationType.CommercialAsset,
    },
    resolver: zodResolver(
      z.object({
        type: z.nativeEnum(NodifiBrokerBibleEnumsApplicationType),
        subType: z.nativeEnum(NodifiBrokerBibleEnumsApplicationType),
      })
    ),
  });

  const applicationType = useCallback(
    (
      value: TypeOfNodifiBrokerBibleEnumsApplicationType,
      subType: string
    ): TypeOfNodifiBrokerBibleEnumsApplicationType => {
      switch (value) {
        case NodifiBrokerBibleEnumsApplicationType.ConsumerAsset:
        case NodifiBrokerBibleEnumsApplicationType.BusinessFunding:
        case NodifiBrokerBibleEnumsApplicationType.PersonalLoan:
          return value;
        case NodifiBrokerBibleEnumsApplicationType.CommercialAsset:
          return subType === NodifiBrokerBibleEnumsApplicationType.NoDoc
            ? NodifiBrokerBibleEnumsApplicationType.NoDoc
            : NodifiBrokerBibleEnumsApplicationType.CommercialAsset;
        default:
          throw new Error('Invalid application type selected');
      }
    },
    []
  );

  const handleChangeType = useCallback(
    (type: TypeOfNodifiBrokerBibleEnumsApplicationType, subType: TypeOfNodifiBrokerBibleEnumsApplicationType) => {
      onChange?.(applicationType(type, subType));
    },
    [applicationType, onChange]
  );

  const type = watch('type');
  const subType = watch('subType');

  return (
    <Box>
      <Box sx={{ width: '64px', height: '64px' }} marginBottom={5}>
        <Box component={'img'} src={'/assets/img/nodifi-ai-icon.svg'} sx={{ width: '100%', height: '100%' }} />
      </Box>

      <Stack spacing={1} marginBottom={5}>
        <Stack direction={'row'} alignItems={'center'} spacing={1}>
          <Typography variant={'h3'} fontWeight={300}>
            Asset Knowledge
          </Typography>
          <Typography variant={'h3'} fontWeight={400} color={'#D8BC79'}>
            X
          </Typography>
          <Typography variant={'h3'} fontWeight={700}>
            Nodifi Insights
          </Typography>
        </Stack>

        <Typography fontWeight={400} color={'text.secondary'}>
          Instant access to Knowledge so you can close deals faster, stay compliant, and empower your clients.
        </Typography>
      </Stack>

      <Stack spacing={1} mb={5}>
        <Box>
          <Chip label="Alpha Release" variant={'light'} color={'warning'} sx={{ borderRadius: 1 }} />
        </Box>

        <Typography variant={'small'} color={'text.secondary'}>
          The product is in development double-check responses provided.
        </Typography>

        <Typography variant={'small'} color={'text.secondary'}>
          Please provide feedback on responses given with the 👍 / 👎 actions. This feedback goes straight to our
          product team.
        </Typography>
      </Stack>

      <Stack spacing={1}>
        <Stack spacing={1.5} direction={'column'}>
          <RadioButtonField
            control={control}
            name="type"
            onChange={(v) => handleChangeType(v as TypeOfNodifiBrokerBibleEnumsApplicationType, subType)}
          >
            <Grid container spacing={1}>
              <Grid size={6}>
                <RadioButton value={NodifiBrokerBibleEnumsApplicationType.ConsumerAsset} title="Consumer Asset" />
              </Grid>

              <Grid size={6}>
                <RadioButton value={NodifiBrokerBibleEnumsApplicationType.CommercialAsset} title="Commercial Asset" />
              </Grid>

              <Grid size={6}>
                <RadioButton value={NodifiBrokerBibleEnumsApplicationType.PersonalLoan} title="Consumer Unsecured" />
              </Grid>

              <Grid size={6}>
                <RadioButton
                  value={NodifiBrokerBibleEnumsApplicationType.BusinessFunding}
                  title="Unsecured Business Funding"
                />
              </Grid>
            </Grid>
          </RadioButtonField>

          <Stack
            spacing={1.5}
            style={{ display: type === NodifiBrokerBibleEnumsApplicationType.CommercialAsset ? 'flex' : 'none' }}
          >
            <Divider />

            <RadioButtonField
              control={control}
              name="subType"
              onChange={(v) => handleChangeType(type, v as TypeOfNodifiBrokerBibleEnumsApplicationType)}
            >
              <Grid container spacing={1}>
                <Grid size={6}>
                  <RadioButton value={NodifiBrokerBibleEnumsApplicationType.CommercialAsset} title="Full Doc" />
                </Grid>

                <Grid size={6}>
                  <RadioButton value={NodifiBrokerBibleEnumsApplicationType.NoDoc} title="No Doc" />
                </Grid>
              </Grid>
            </RadioButtonField>
          </Stack>
        </Stack>
      </Stack>
    </Box>
  );
};
