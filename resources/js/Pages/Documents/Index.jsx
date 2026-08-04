import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Folder, FileText, Upload, FolderPlus, Trash2 } from 'lucide-react';

export default function Index({ documents, currentFolder }) {
    const [folderName, setFolderName] = useState('');
    const [file, setFile] = useState(null);

    const handleCreateFolder = (e) => {
        e.preventDefault();
        router.post(route('documents.folder'), { name: folderName, parent_id: currentFolder?.id || null }, {
            onSuccess: () => setFolderName('')
        });
    };

    const handleUploadFile = (e) => {
        e.preventDefault();
        if (!file) return;
        const formData = new FormData();
        formData.append('file', file);
        if (currentFolder?.id) {
            formData.append('parent_id', currentFolder.id);
        }
        router.post(route('documents.upload'), formData, {
            onSuccess: () => setFile(null)
        });
    };

    const handleDelete = (id) => {
        if (confirm('Delete document/folder?')) {
            router.delete(route('documents.destroy', id));
        }
    };

    return (
        <AuthenticatedLayout header="Document Vault & Shared Files">
            <Head title="Documents" />

            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                    <form onSubmit={handleCreateFolder} className="flex items-center space-x-2 text-xs">
                        <input
                            type="text"
                            placeholder="New Folder Name"
                            value={folderName}
                            onChange={(e) => setFolderName(e.target.value)}
                            className="rounded-xl border-slate-200 py-1.5"
                            required
                        />
                        <button type="submit" className="bg-slate-900 text-white px-3 py-2 rounded-xl font-bold flex items-center space-x-1">
                            <FolderPlus className="w-3.5 h-3.5" />
                            <span>Folder</span>
                        </button>
                    </form>

                    <form onSubmit={handleUploadFile} className="flex items-center space-x-2 text-xs">
                        <input
                            type="file"
                            onChange={(e) => setFile(e.target.files[0])}
                            className="text-xs"
                            required
                        />
                        <button type="submit" className="bg-indigo-600 text-white px-3 py-2 rounded-xl font-bold flex items-center space-x-1">
                            <Upload className="w-3.5 h-3.5" />
                            <span>Upload File</span>
                        </button>
                    </form>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    {documents.map((doc) => (
                        <div key={doc.id} className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                            <div className="flex items-center space-x-3 truncate">
                                {doc.is_folder ? (
                                    <Folder className="w-8 h-8 text-amber-500 shrink-0" />
                                ) : (
                                    <FileText className="w-8 h-8 text-indigo-500 shrink-0" />
                                )}
                                <div className="truncate">
                                    <p className="font-bold text-slate-800 text-xs truncate">{doc.name}</p>
                                    <p className="text-[10px] text-slate-400">{doc.is_folder ? 'Folder' : doc.file_type}</p>
                                </div>
                            </div>
                            <button onClick={() => handleDelete(doc.id)} className="text-rose-500 hover:bg-rose-50 p-1 rounded">
                                <Trash2 className="w-4 h-4" />
                            </button>
                        </div>
                    ))}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
