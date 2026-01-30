import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import RemoveIcon from '@mui/icons-material/RemoveOutlined';
import {
  Autocomplete,
  Avatar,
  Chip,
  FormControlLabel,
  IconButton,
  Radio,
  RadioGroup,
  Stack,
  styled,
  TextField,
  Typography,
} from '@mui/material';
import { CrmEnumsEntityType, CrmEnumsRelationshipType, NodifiEnumKindsPart } from '@nodifi/types';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useGetOrganisation } from '../../../hooks';
import { AddIndividualRelationshipSchemaType, AddOrganisationRelationshipSchemaType } from '../../../schemas';

const StyledChip = styled(Chip)(() => ({
  borderRadius: 4,
}));

interface SelectConnectionProps {
  connection: App.Crm.Organisations.Data.Responses.ApplicableRelationshipData;
}

export const SelectConnection = ({ connection }: SelectConnectionProps) => {
  const { organisation } = useParams();
  const { data: organisationData } = useGetOrganisation(organisation);

  const isOrganisation = useMemo(
    () => connection.entityType === CrmEnumsEntityType.Organisation,
    [connection.entityType]
  );

  const connectedEntityOptions = useMemo(
    () => [
      { id: NodifiEnumKindsPart.Partner, name: 'Partner' },
      { id: NodifiEnumKindsPart.BeneficialOwner, name: 'Beneficial owner' },
      { id: NodifiEnumKindsPart.Trustee, name: 'Trustee' },
    ],
    []
  );

  const relatedEntityOptions = useMemo(
    () => [
      { id: NodifiEnumKindsPart.Guarantor, name: 'Guarantor' },
      { id: NodifiEnumKindsPart.Solicitor, name: 'Solicitor' },
      { id: NodifiEnumKindsPart.Accountant, name: 'Accountant' },
    ],
    []
  );

  const professionalContactsOptions = useMemo(
    () => [
      { id: `${NodifiEnumKindsPart.Solicitor}`, name: 'Solicitor' },
      { id: `${NodifiEnumKindsPart.Accountant}`, name: 'Accountant' },
    ],
    []
  );

  const { control, setValue, watch } = useFormContext<
    AddIndividualRelationshipSchemaType | AddOrganisationRelationshipSchemaType
  >();

  const relationshipTypeValue = watch('relationshipType');
  const kindValue = watch('kind');
  const keyIndividualIdsValue = watch('keyIndividualIds');
  const throughOrganisationIdValue = watch('throughOrganisationId');
  const keyIndividualIds = useMemo(() => keyIndividualIdsValue || [], [keyIndividualIdsValue]);

  const selectedIndividuals = useMemo(
    () => connection.applicableIndividuals.filter((i) => keyIndividualIds.includes(i.nodeId)),
    [connection.applicableIndividuals, keyIndividualIds]
  );

  const selectedOrganisation = useMemo(
    () => connection.applicableOrganisations.find((organisation) => organisation.nodeId === throughOrganisationIdValue),
    [connection.applicableOrganisations, throughOrganisationIdValue]
  );

  const showProfessionalContact = useMemo(
    () => (isOrganisation ? true : !!connection.applicableOrganisations.length),
    [isOrganisation, connection.applicableOrganisations]
  );

  return (
    <Stack sx={{ px: 3, py: 2 }} spacing={2}>
      <Stack direction="row" spacing={2} alignItems="center">
        <Avatar
          variant="rounded"
          sx={(theme) => ({
            backgroundColor: isOrganisation ? theme.palette.primary.lighter : theme.palette.green[50],
            borderRadius: 4,
          })}
        >
          {isOrganisation ? <BusinessOutlined color="primary" /> : <PersonOutlineOutlined color="success" />}
        </Avatar>
        <Stack flexGrow={1} spacing={0.5}>
          <Typography variant="body2" fontWeight="bold">
            {connection.title} - {connection.id}
          </Typography>
          <Typography variant="small" color="text.secondary">
            {connection.subtitles.join(' • ')}
          </Typography>
        </Stack>
        <Stack direction="row" spacing={1} alignItems="center">
          {connection.roles.map((role) => (
            <StyledChip color="info" label={role} size="small" key={role} />
          ))}
        </Stack>
      </Stack>
      <Stack spacing={2}>
        {isOrganisation && (
          <Stack>
            <Typography variant="h6">Connected Entity</Typography>
            <RadioGroup
              value={relationshipTypeValue === CrmEnumsRelationshipType.ConnectedOrganisation ? kindValue : null}
              onChange={(e) => {
                setValue('relationshipType', CrmEnumsRelationshipType.ConnectedOrganisation);
                setValue('kind', e.target.value);
                setValue('organisationId', connection.id);
              }}
            >
              {connectedEntityOptions.map((role) => (
                <Stack key={role.id}>
                  <FormControlLabel
                    key={role.id}
                    value={role.id}
                    control={<Radio size="small" />}
                    label={
                      <Typography variant="body2">
                        {role.name} {role.id === NodifiEnumKindsPart.Partner ? 'in' : 'of'} {connection.title}
                      </Typography>
                    }
                  />
                </Stack>
              ))}
            </RadioGroup>
          </Stack>
        )}
        <Stack>
          <Typography variant="h6">Related Entity</Typography>
          <RadioGroup
            value={relationshipTypeValue === CrmEnumsRelationshipType.RelatedEntity ? kindValue : null}
            onChange={(e) => {
              setValue('relationshipType', CrmEnumsRelationshipType.RelatedEntity);
              setValue('kind', e.target.value);
              setValue(isOrganisation ? 'organisationId' : 'individualId', connection.id);
            }}
          >
            {relatedEntityOptions.map((role) => (
              <Stack key={role.id}>
                <FormControlLabel
                  value={role.id}
                  control={<Radio size="small" />}
                  label={
                    <Stack direction="row" spacing={1} alignItems="center">
                      <Typography variant="body2">{role.name} for</Typography>
                      <Typography>{connection.title}</Typography>
                    </Stack>
                  }
                />
                {isOrganisation &&
                  relationshipTypeValue === CrmEnumsRelationshipType.RelatedEntity &&
                  kindValue === role.id && (
                    <Stack spacing={1} pl={3}>
                      <Controller
                        control={control}
                        name="keyIndividualIds"
                        render={({ field: { onChange } }) => (
                          <>
                            <Stack spacing={1}>
                              {selectedIndividuals.map((individual) => (
                                <Stack key={individual.nodeId} direction="row" spacing={2} alignItems="center">
                                  <Avatar
                                    variant="rounded"
                                    sx={(theme) => ({
                                      backgroundColor: theme.palette.green[50],
                                      borderRadius: 4,
                                    })}
                                  >
                                    <PersonOutlineOutlined color="success" />
                                  </Avatar>
                                  <Stack flexGrow={1}>
                                    <Stack direction="row" spacing={1} alignItems="center">
                                      <Typography variant="body2">{individual.title}</Typography>
                                      <Typography variant="small" color="text.secondary">
                                        {individual.titleSuffix}
                                      </Typography>
                                    </Stack>
                                    <Typography variant="small" color="text.secondary">
                                      {individual.subtitles.join(' • ')}
                                    </Typography>
                                  </Stack>
                                  <IconButton
                                    color="error"
                                    size="small"
                                    onClick={() => onChange(keyIndividualIds.filter((id) => id !== individual.nodeId))}
                                    sx={{
                                      backgroundColor: 'error.lighter',
                                      borderRadius: 1,
                                    }}
                                  >
                                    <RemoveIcon />
                                  </IconButton>
                                </Stack>
                              ))}
                            </Stack>
                            <Autocomplete
                              getOptionLabel={(option) => option.title}
                              options={connection.applicableIndividuals.filter(
                                (individual) => !keyIndividualIds.includes(individual.nodeId)
                              )}
                              onChange={(_, newValue) => newValue && onChange([...keyIndividualIds, newValue.nodeId])}
                              renderInput={(params) => (
                                <TextField {...params} placeholder="Add key individual" size="small" />
                              )}
                            />
                          </>
                        )}
                      />
                    </Stack>
                  )}
              </Stack>
            ))}
          </RadioGroup>
        </Stack>
        {showProfessionalContact && (
          <Stack>
            <Typography variant="h6">Professional Contact</Typography>
            <RadioGroup
              value={relationshipTypeValue === CrmEnumsRelationshipType.ProfessionalContact ? kindValue : null}
              onChange={(e) => {
                setValue('relationshipType', CrmEnumsRelationshipType.ProfessionalContact);
                setValue('kind', e.target.value);
                setValue(isOrganisation ? 'organisationId' : 'individualId', connection.id);
              }}
            >
              {professionalContactsOptions.map((role) => (
                <Stack key={role.id}>
                  <FormControlLabel
                    value={role.id}
                    control={<Radio size="small" />}
                    label={
                      <Stack direction="row" spacing={1} alignItems="center">
                        <Typography variant="body2">{role.name} for</Typography>
                        <Typography>{organisationData?.displayName}</Typography>
                      </Stack>
                    }
                  />
                  {!isOrganisation &&
                    relationshipTypeValue === CrmEnumsRelationshipType.ProfessionalContact &&
                    kindValue === role.id && (
                      <Stack spacing={1} pl={3}>
                        <Controller
                          control={control}
                          name="throughOrganisationId"
                          render={({ field: { onChange } }) => (
                            <>
                              <Stack spacing={1}>
                                {selectedOrganisation && (
                                  <Stack
                                    key={selectedOrganisation.nodeId}
                                    direction="row"
                                    spacing={2}
                                    alignItems="center"
                                  >
                                    <Avatar
                                      variant="rounded"
                                      sx={(theme) => ({
                                        backgroundColor: theme.palette.primary.lighter,
                                        borderRadius: 4,
                                      })}
                                    >
                                      <BusinessOutlined color="primary" />
                                    </Avatar>
                                    <Stack flexGrow={1}>
                                      <Stack direction="row" spacing={1} alignItems="center">
                                        <Typography variant="body2">{selectedOrganisation.title}</Typography>
                                        <Typography variant="small" color="text.secondary">
                                          {selectedOrganisation.titleSuffix}
                                        </Typography>
                                      </Stack>
                                      <Typography variant="small" color="text.secondary">
                                        {selectedOrganisation.subtitles.join(' • ')}
                                      </Typography>
                                    </Stack>
                                    <IconButton
                                      color="error"
                                      size="small"
                                      onClick={() => onChange(undefined)}
                                      sx={{
                                        backgroundColor: 'error.lighter',
                                        borderRadius: 1,
                                      }}
                                    >
                                      <RemoveIcon />
                                    </IconButton>
                                  </Stack>
                                )}
                              </Stack>
                              <Autocomplete
                                getOptionLabel={(option) => option.title}
                                options={connection.applicableOrganisations}
                                onChange={(_, newValue) => {
                                  if (newValue) {
                                    onChange(newValue.nodeId);
                                  }
                                }}
                                renderInput={(params) => (
                                  <TextField {...params} placeholder="Select organisation" size="small" />
                                )}
                              />
                            </>
                          )}
                        />
                      </Stack>
                    )}
                </Stack>
              ))}
            </RadioGroup>
          </Stack>
        )}
      </Stack>
    </Stack>
  );
};
