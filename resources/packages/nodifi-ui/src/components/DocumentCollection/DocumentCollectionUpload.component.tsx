import { Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { Control, UseFormSetValue } from 'react-hook-form';
import { DocumentCollectionType } from '../../constants';
import { DocumentCollectionUploadFormSchema } from '../../schemas';
import { ScrollToSection } from '../ScrollToSection/ScrollToSection.component';
import { ScrollToSectionSidebar } from '../ScrollToSection/ScrollToSectionSidebar.component';
import { DocumentCollectionUploadTable } from './DocumentCollectionUploadTable.component';

interface DocumenCollectionUploadProps {
  subjects: App.DocumentCollection.Data.Responses.SubjectData[];
  setValue: UseFormSetValue<DocumentCollectionUploadFormSchema>;
  control: Control<DocumentCollectionUploadFormSchema>;
}

export const DocumentCollectionUpload = ({ subjects, setValue, control }: DocumenCollectionUploadProps) => {
  const sections = useMemo(() => subjects.map((s) => ({ id: s.id, label: s.name })), [subjects]);

  return (
    <Stack spacing={2} flexGrow={1}>
      <Stack spacing={1}>
        <Typography>
          Please upload the requested documents. After you've selected all the necessary files, click Send Documents to
          send them to your broker.
        </Typography>
        <Typography variant="small" color="text.secondary">
          Maximum file size: 20MB. Accepted file types: png, jpg, jpeg, pdf, doc, docx.
        </Typography>
      </Stack>

      <Stack flexGrow={1}>
        <ScrollToSection
          sections={sections}
          sx={{ overflow: 'visible' }}
          renderContent={({ registerRef, currentSection, handleScrollToSection }) => (
            <>
              {subjects.length > 1 && (
                <Stack
                  display={{ xs: 'none', lg: 'flex' }}
                  sx={{
                    position: 'sticky',
                    height: 'fit-content',
                    top: 0,
                  }}
                >
                  <ScrollToSectionSidebar
                    sections={sections}
                    currentSection={currentSection}
                    handleScrollToSection={handleScrollToSection}
                  />
                </Stack>
              )}

              <Stack flexGrow={1} spacing={4} mb={2}>
                {subjects.map((subject) => (
                  <Stack key={subject.id} ref={(el) => registerRef(subject.id, el)}>
                    <Typography
                      variant="h2"
                      mt={2}
                      pb={1}
                      sx={(theme) => ({
                        position: { xs: 'sticky', md: 'static' },
                        backgroundColor: theme.palette.common.white,
                        zIndex: 1,
                        top: '48px',
                      })}
                    >
                      {subject.name}
                    </Typography>

                    <DocumentCollectionUploadTable
                      subject={subject}
                      documentType={DocumentCollectionType.identification}
                      setValue={setValue}
                      control={control}
                    />

                    <DocumentCollectionUploadTable
                      subject={subject}
                      documentType={DocumentCollectionType.income}
                      setValue={setValue}
                      control={control}
                    />

                    <DocumentCollectionUploadTable
                      subject={subject}
                      documentType={DocumentCollectionType.bankStatements}
                      setValue={setValue}
                      control={control}
                    />

                    <DocumentCollectionUploadTable
                      subject={subject}
                      documentType={DocumentCollectionType.custom}
                      setValue={setValue}
                      control={control}
                    />
                  </Stack>
                ))}
              </Stack>
            </>
          )}
        />
      </Stack>
    </Stack>
  );
};
