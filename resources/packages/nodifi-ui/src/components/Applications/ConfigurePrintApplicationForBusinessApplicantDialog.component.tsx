import { zodResolver } from '@hookform/resolvers/zod';
import ExpandMore from '@mui/icons-material/ExpandMore';
import {
  Accordion,
  AccordionDetails,
  AccordionSummary,
  Box,
  FormControlLabel,
  Stack,
  styled,
  Typography,
} from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { Modal } from '../../constants';
import { useModal, usePrintBusinessApplication, usePrintBusinessApplicationConfig } from '../../hooks';
import { PrintBusinessApplicationRequest } from '../../hooks/Applications/usePrintBusinessApplication';
import {
  configurePrintApplicationForBusinessSchema,
  ConfigurePrintApplicationForBusinessSchemaType,
} from '../../schemas';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { PageLoader } from '../common/Page/PageLoader';
import { CheckboxField } from '../Forms/CheckboxField.component';

const transformPrintApplicationForBusinessSchemaToRequest = (
  form: ConfigurePrintApplicationForBusinessSchemaType
): PrintBusinessApplicationRequest => ({
  applicationSummary: form.applicationSummary,
  securities: form.securities,
  references: form.references,
  structures: form.structures.filter((structure) => structure.checked),
  businesses: form.businesses.filter((business) => business.checked),
  people: form.people.filter((people) => people.checked),
});

const StyledAccordionSummary = styled(AccordionSummary)(({ theme }) => ({
  backgroundColor: theme.palette.grey[100],
  borderBottomWidth: 1,
  borderBottomColor: theme.palette.grey[300],
  borderBottomStyle: 'solid',
  borderRadius: 'none',
  paddingLeft: 24,
  paddingRight: 24,
  boxShadow: 'none',
  paddingTop: 8,
  paddingBottom: 10,
  minHeight: 'auto !important',
  '>.MuiAccordionSummary-content': {
    margin: '0px !important',
  },
}));

const StyledAccordionDetails = styled(AccordionDetails)(() => ({
  borderBottom: 'none',
  padding: 0,
}));

const StyledRow = styled(Box)(({ theme }) => ({
  borderBottomWidth: 1,
  borderBottomColor: theme.palette.grey[300],
  paddingLeft: 24,
  paddingRight: 24,
}));

const StyledChildRow = styled(Box)(() => ({
  borderBottomWidth: 1,
  borderBottomColor: 'grey.300',
  paddingLeft: 24,
  paddingRight: 24,
}));

const StyledAccordion = styled(Accordion)(() => ({
  boxShadow: 'none',
  borderBottom: 'none',
  margin: '0px !important',
}));

export const ConfigurePrintApplicationForBusinessApplicant = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.ConfigurePrintApplicationForBusinessApplicantDialog);
  const { data: printBusinessData, isLoading } = usePrintBusinessApplicationConfig(application, {
    enabled: isOpen,
  });
  const { mutateAsync: printApplication, isLoading: isPrintingApplication } = usePrintBusinessApplication(application);

  const { control, watch, setValue, handleSubmit } = useForm<ConfigurePrintApplicationForBusinessSchemaType>({
    resolver: zodResolver(configurePrintApplicationForBusinessSchema),
    mode: 'onBlur',
    defaultValues: {
      applicationSummary: true,
      securities: true,
      references: true,
      structures: [],
      businesses: [],
      people: [],
    },
    ...(printBusinessData && {
      values: {
        applicationSummary: true,
        securities: true,
        references: true,
        structures: printBusinessData.structures.map((structure) => ({
          id: structure.id,
          checked: true,
        })),
        businesses: printBusinessData.businesses.map((business) => ({
          id: business.id,
          checked: true,
          income: true,
          assetsAndLiabilities: true,
        })),
        people: printBusinessData.people.map((person) => ({
          id: person.id,
          checked: true,
          creditDetails: true,
          addressHistory: true,
          income: true,
          assetsAndLiabilities: true,
          expenses: true,
        })),
      },
    }),
  });

  const handleExportPdf = useCallback(async () => {
    handleSubmit(
      async (data) => {
        const { uri } = await printApplication(transformPrintApplicationForBusinessSchemaToRequest(data));
        window.open(uri, '_blank');
        close();
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [printApplication, close, handleSubmit]);

  const watchBusinesses = watch('businesses');
  const watchPeople = watch('people');

  const handleBusinessChange = (e: boolean, index: number) => {
    setValue(`businesses.${index}.income`, e);
    setValue(`businesses.${index}.assetsAndLiabilities`, e);
  };

  const handlePeopleChange = (e: boolean, index: number) => {
    setValue(`people.${index}.creditDetails`, e);
    setValue(`people.${index}.addressHistory`, e);
    setValue(`people.${index}.income`, e);
    setValue(`people.${index}.assetsAndLiabilities`, e);
    setValue(`people.${index}.expenses`, e);
  };

  return (
    <BaseDrawer
      title={'Export Application PDF'}
      open={isOpen}
      onClose={close}
      primaryAction={{
        text: 'Export PDF',
        onClick: handleExportPdf,
        buttonProps: {
          variant: 'contained',
          color: 'primary',
          loading: isPrintingApplication,
          disabled: isPrintingApplication,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      disableContentPadding
    >
      {isLoading ? (
        <PageLoader isLoading />
      ) : (
        <>
          <StyledRow>
            <FormControlLabel
              label={'Application Summary'}
              control={<CheckboxField control={control} name={'applicationSummary'} />}
            />
          </StyledRow>
          <StyledRow>
            <FormControlLabel label={'Securities'} control={<CheckboxField control={control} name={'securities'} />} />
          </StyledRow>
          <StyledRow>
            <FormControlLabel label={'References'} control={<CheckboxField control={control} name={'references'} />} />
          </StyledRow>
          <StyledAccordion defaultExpanded>
            <StyledAccordionSummary
              expandIcon={<ExpandMore />}
              aria-controls="business-structure-content"
              id="business-structure"
            >
              <Typography variant={'body2'}>Business Structure</Typography>
            </StyledAccordionSummary>
            <StyledAccordionDetails>
              <Stack sx={{ padding: 0, margin: 0 }}>
                {printBusinessData?.structures &&
                  printBusinessData.structures.map((item: { id: string; title: string }, index) => (
                    <StyledChildRow key={item.id}>
                      <FormControlLabel
                        label={item.title}
                        control={
                          <CheckboxField control={control} name={`structures.${index}.checked`} defaultChecked />
                        }
                      />
                    </StyledChildRow>
                  ))}
              </Stack>
            </StyledAccordionDetails>
          </StyledAccordion>
          <StyledAccordion defaultExpanded>
            <StyledAccordionSummary expandIcon={<ExpandMore />} aria-controls="businesses-content" id="businesses">
              <Typography variant={'body2'}>Businesses</Typography>
            </StyledAccordionSummary>
            <StyledAccordionDetails>
              <Stack sx={{ padding: 0, margin: 0 }}>
                {printBusinessData?.businesses &&
                  printBusinessData.businesses.map((item: { id: string; title: string }, index) => (
                    <StyledChildRow key={item.id}>
                      <FormControlLabel
                        label={item.title}
                        control={
                          <CheckboxField
                            control={control}
                            name={`businesses.${index}.checked`}
                            onChange={(e) => handleBusinessChange(e, index)}
                            defaultChecked
                          />
                        }
                      />
                      <StyledChildRow>
                        <FormControlLabel
                          label={'Income'}
                          control={
                            <CheckboxField
                              control={control}
                              name={`businesses.${index}.income`}
                              disabled={!watchBusinesses?.[index]?.checked}
                              defaultChecked
                            />
                          }
                        />
                      </StyledChildRow>
                      <StyledChildRow sx={{ borderBottom: 'none' }}>
                        <FormControlLabel
                          label={'Assets & Liabilities'}
                          control={
                            <CheckboxField
                              control={control}
                              name={`businesses.${index}.assetsAndLiabilities`}
                              disabled={!watchBusinesses?.[index]?.checked}
                              defaultChecked
                            />
                          }
                        />
                      </StyledChildRow>
                    </StyledChildRow>
                  ))}
              </Stack>
            </StyledAccordionDetails>
          </StyledAccordion>
          <StyledAccordion defaultExpanded>
            <StyledAccordionSummary expandIcon={<ExpandMore />} aria-controls="people" id="people">
              <Typography variant={'body2'}>People</Typography>
            </StyledAccordionSummary>
            <StyledAccordionDetails>
              <Stack sx={{ padding: 0, margin: 0 }}>
                {printBusinessData?.people &&
                  printBusinessData.people.map((item: { id: string; title: string }, index) => (
                    <StyledChildRow key={item.id}>
                      <FormControlLabel
                        label={item.title}
                        control={
                          <CheckboxField
                            control={control}
                            name={`people.${index}.checked`}
                            onChange={(e) => handlePeopleChange(e, index)}
                            defaultChecked
                          />
                        }
                      />
                      <StyledChildRow>
                        <FormControlLabel
                          label={'Credit details'}
                          control={
                            <CheckboxField
                              control={control}
                              name={`people.${index}.creditDetails`}
                              disabled={!watchPeople?.[index]?.checked}
                              defaultChecked
                            />
                          }
                        />
                      </StyledChildRow>
                      <StyledChildRow>
                        <FormControlLabel
                          label={'Address History'}
                          control={
                            <CheckboxField
                              control={control}
                              name={`people.${index}.addressHistory`}
                              disabled={!watchPeople?.[index]?.checked}
                              defaultChecked
                            />
                          }
                        />
                      </StyledChildRow>
                      <StyledChildRow>
                        <FormControlLabel
                          label={'Income'}
                          control={
                            <CheckboxField
                              control={control}
                              name={`people.${index}.income`}
                              disabled={!watchPeople?.[index]?.checked}
                              defaultChecked
                            />
                          }
                        />
                      </StyledChildRow>
                      <StyledChildRow>
                        <FormControlLabel
                          label={'Assets & Liabilities'}
                          control={
                            <CheckboxField
                              control={control}
                              name={`people.${index}.assetsAndLiabilities`}
                              disabled={!watchPeople?.[index]?.checked}
                              defaultChecked
                            />
                          }
                        />
                      </StyledChildRow>
                      <StyledChildRow sx={{ borderBottom: 'none' }}>
                        <FormControlLabel
                          label={'General household expenses'}
                          control={
                            <CheckboxField
                              control={control}
                              name={`people.${index}.expenses`}
                              disabled={!watchPeople?.[index]?.checked}
                              defaultChecked
                            />
                          }
                        />
                      </StyledChildRow>
                    </StyledChildRow>
                  ))}
              </Stack>
            </StyledAccordionDetails>
          </StyledAccordion>
        </>
      )}
    </BaseDrawer>
  );
};
