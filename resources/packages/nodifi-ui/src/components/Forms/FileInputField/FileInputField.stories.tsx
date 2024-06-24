import { FileInputField } from '@/components';
import { Meta, StoryObj } from '@storybook/react';
import { useState } from 'react';

const meta = {
  title: 'Components/Form/File Input Field',
  component: FileInputField,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=22167-132104&t=G0qI2NkoBYl3N8cO-0',
    },
  },
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof FileInputField>;

type Story = StoryObj<typeof FileInputField>;

export default meta;

export const Default: Story = {
  decorators: [
    () => {
      const [file, setFile] = useState<File | null>(null);
      return <FileInputField fullWidth placeholder={'Select File'} value={file} onChange={(file) => setFile(file)} />;
    },
  ],
};

export const WithFileSize: Story = {
  decorators: [
    () => {
      const [file, setFile] = useState<File | null>(null);
      return (
        <FileInputField
          fullWidth
          placeholder={'Select File'}
          value={file}
          showFileSize
          onChange={(file) => setFile(file)}
        />
      );
    },
  ],
};
