import {
  BusinessApplicantAndDescription,
  DeleteDialog,
  DevelopmentCostsTable,
  NavigationBack,
  OtherInputsForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  ProfitCalculationSummary,
  PropertiesTable,
  PropertyDevelopmentFundingWorksheetSchemaType,
  propertyDevelopmentFundingWorksheetFormSchema,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export interface PropertyDevelopmentFundingWorksheetProps {
  previousStep?: string;
  existingBusinesses?: App.ApplicationForms.Data.Responses.BusinessData[];
  onUpdate?: () => void;
  onDelete?: () => void;
}

export const PropertyDevelopmentFundingWorksheet = ({
  existingBusinesses,
  previousStep,
  onUpdate,
  onDelete,
}: PropertyDevelopmentFundingWorksheetProps) => {
  const navigate = useNavigate();
  const [setOpen, setClose, isOpen] = useModal(Modal.DeleteDialog);

  const methods = useForm<PropertyDevelopmentFundingWorksheetSchemaType>({
    resolver: zodResolver(propertyDevelopmentFundingWorksheetFormSchema),
    defaultValues: {
      calculatorName: '',
      description: '',
      address: '',
      properties: [{ typeOfProperty: '', units: '', unitValue: '', grossValue: '' }],
      developmentCosts: {
        acquisition: {
          landValuation: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          acquisitionCosts: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          developmentApprovalCosts: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          other: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          acquisitionSubtotal: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
        },
        development: {
          constructionCosts: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          contingency: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          councilFees: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          statutoryCosts: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          consultants: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          strataCosts: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          managementFees: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          marketing: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          sellingCosts: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          financingCosts: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          openSpaceFees: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
          developmentSubtotal: {
            totalCost: '',
            contribution: '',
            bankFunding: '',
            perUnit: '',
          },
        },
        gst: {
          totalCost: '',
          contribution: '',
          bankFunding: '',
          perUnit: '',
        },
        capitalisedInterest: {
          totalCost: '',
          contribution: '',
          bankFunding: '',
          perUnit: '',
        },
        totalDevelopmentCosts: {
          totalCost: '',
          contribution: '',
          bankFunding: '',
          perUnit: '',
        },
      },
      sellingCosts: '0',
      totalPresales: '0',
    },
    mode: 'onChange',
  });

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: () => {
          /* TODO: Implement export functionality */
        },
      },
    ];
  }, []);

  const handleBack = useCallback(() => navigate('../'), [navigate]);

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        {previousStep && <NavigationBack label={previousStep} onClick={handleBack} />}
        <PageTitle title={'Property Development Funding Worksheet'} actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <BusinessApplicantAndDescription existingBusinesses={existingBusinesses} />

          <Stack spacing={2}>
            <PropertiesTable />

            <DevelopmentCostsTable />

            <OtherInputsForm />

            <ProfitCalculationSummary />
          </Stack>
        </FormProvider>

        {previousStep && (
          <>
            <PageActions
              primaryAction={{
                text: 'Save',
                onClick: onUpdate || (() => undefined),
              }}
              secondaryAction={{
                text: 'Cancel',
                onClick: handleBack,
              }}
              tertiaryAction={{
                text: 'Delete',
                onClick: setOpen,
                buttonProps: {
                  variant: 'text',
                  color: 'error',
                },
                icon: Delete,
              }}
            />
            <DeleteDialog
              title={'Delete Worksheet'}
              onCancel={setClose}
              onClose={setClose}
              onDelete={onDelete || (() => undefined)}
              open={isOpen}
            >
              <Stack spacing={4}>
                <Typography>Are you sure you want to delete this property development funding worksheet?</Typography>
              </Stack>
            </DeleteDialog>
          </>
        )}
      </PageContent>
    </PageContainer>
  );
};
