import { useState, useEffect } from 'react';
import { initializeApp } from 'firebase/app';
import { getAuth, signInWithCustomToken, signInAnonymously, onAuthStateChanged } from 'firebase/auth';
import { getFirestore, doc, collection, onSnapshot, addDoc, updateDoc, deleteDoc, query } from 'firebase/firestore';
import { Edit2, Trash2 } from 'lucide-react';

// Acessa as configurações do Firebase fornecidas pelo ambiente.
// O 'JSON.parse' é necessário pois a configuração é uma string.
const firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');
const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : '';
const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';

// Inicializa o Firebase e o Firestore.
const app = initializeApp(firebaseConfig);
const db = getFirestore(app);
const auth = getAuth(app);

// Componente principal da aplicação.
export default function App() {
  // Estados para gerenciar a aplicação.
  const [dbInstance, setDbInstance] = useState(null);
  const [authInstance, setAuthInstance] = useState(null);
  const [userId, setUserId] = useState(null);
  const [isAuthReady, setIsAuthReady] = useState(false);
  const [candidates, setCandidates] = useState([]);
  const [newCandidateName, setNewCandidateName] = useState('');
  const [newCandidateEmail, setNewCandidateEmail] = useState('');
  const [newCandidateStatus, setNewCandidateStatus] = useState('Em Análise');
  
  // Estados para o modal de edição
  const [showEditModal, setShowEditModal] = useState(false);
  const [editingCandidate, setEditingCandidate] = useState(null);
  
  // Estados para o modal de exclusão
  const [showDeleteModal, setShowDeleteModal] = useState(false);
  const [deletingCandidate, setDeletingCandidate] = useState(null);

  // Efeito para inicializar a autenticação do Firebase.
  // Isso acontece apenas uma vez quando o componente é montado.
  useEffect(() => {
    const initFirebase = async () => {
      try {
        if (initialAuthToken) {
          await signInWithCustomToken(auth, initialAuthToken);
        } else {
          await signInAnonymously(auth);
        }
      } catch (error) {
        console.error('Erro ao autenticar:', error);
      }
      
      // Define os estados após a autenticação.
      setDbInstance(db);
      setAuthInstance(auth);
      
      // Observa mudanças no estado de autenticação.
      onAuthStateChanged(auth, (user) => {
        if (user) {
          setUserId(user.uid);
        } else {
          setUserId(null);
        }
        setIsAuthReady(true);
      });
    };

    initFirebase();
  }, []);

  // Efeito para buscar e ouvir em tempo real os dados dos candidatos.
  // Depende da autenticação estar pronta e da instância do DB existir.
  useEffect(() => {
    if (!isAuthReady || !dbInstance || !userId) return;

    // Define o caminho da coleção para dados públicos.
    // Isso permite que múltiplos usuários (se autenticados) compartilhem a mesma lista.
    const collectionPath = `/artifacts/${appId}/public/data/candidates`;
    const candidatesRef = collection(dbInstance, collectionPath);
    const q = query(candidatesRef);

    // Usa onSnapshot para ouvir em tempo real as mudanças na coleção.
    const unsubscribe = onSnapshot(q, (snapshot) => {
      const candidatesData = [];
      snapshot.forEach((doc) => {
        candidatesData.push({ id: doc.id, ...doc.data() });
      });
      setCandidates(candidatesData);
    });

    // Limpeza do listener quando o componente é desmontado.
    return () => unsubscribe();
  }, [isAuthReady, dbInstance, userId]);

  // Função para adicionar um novo candidato ao Firestore.
  const handleAddCandidate = async (e) => {
    e.preventDefault();
    if (!newCandidateName || !newCandidateEmail || !dbInstance) {
      alert('Nome e Email são obrigatórios!');
      return;
    }

    try {
      await addDoc(collection(dbInstance, `/artifacts/${appId}/public/data/candidates`), {
        nome: newCandidateName,
        email: newCandidateEmail,
        status: newCandidateStatus,
        createdAt: new Date(),
        createdBy: userId,
      });
      
      // Limpa os campos do formulário após adicionar.
      setNewCandidateName('');
      setNewCandidateEmail('');
      setNewCandidateStatus('Em Análise');
      
    } catch (error) {
      console.error('Erro ao adicionar candidato:', error);
    }
  };
  
  // Função para abrir o modal de edição com os dados do candidato.
  const handleEdit = (candidate) => {
    setEditingCandidate(candidate);
    setShowEditModal(true);
  };
  
  // Função para atualizar um candidato no Firestore.
  const handleUpdateCandidate = async (e) => {
    e.preventDefault();
    if (!editingCandidate || !dbInstance) return;

    try {
      const candidateDocRef = doc(dbInstance, `/artifacts/${appId}/public/data/candidates`, editingCandidate.id);
      await updateDoc(candidateDocRef, {
        nome: editingCandidate.nome,
        email: editingCandidate.email,
        status: editingCandidate.status,
      });
      setShowEditModal(false);
      setEditingCandidate(null);
    } catch (error) {
      console.error('Erro ao atualizar candidato:', error);
    }
  };
  
  // Função para abrir o modal de confirmação de exclusão.
  const handleDelete = (candidate) => {
    setDeletingCandidate(candidate);
    setShowDeleteModal(true);
  };
  
  // Função para excluir um candidato no Firestore.
  const handleConfirmDelete = async () => {
    if (!deletingCandidate || !dbInstance) return;

    try {
      const candidateDocRef = doc(dbInstance, `/artifacts/${appId}/public/data/candidates`, deletingCandidate.id);
      await deleteDoc(candidateDocRef);
      setShowDeleteModal(false);
      setDeletingCandidate(null);
    } catch (error) {
      console.error('Erro ao excluir candidato:', error);
    }
  };

  return (
    <div className="min-h-screen bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 p-4 font-sans flex flex-col items-center">
      <div className="w-full max-w-4xl bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl space-y-8">
        <h1 className="text-4xl font-bold text-center text-blue-600 dark:text-blue-400 mb-6">
          Gerenciador de Candidatos
        </h1>

        {/* Exibe o User ID para fins de colaboração, conforme instruído. */}
        {userId && (
          <div className="text-center text-sm text-gray-500 dark:text-gray-400 break-all">
            <span className="font-semibold">Seu ID de Usuário:</span> {userId}
          </div>
        )}

        {/* Formulário para adicionar novos candidatos */}
        <form onSubmit={handleAddCandidate} className="space-y-4">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input
              type="text"
              placeholder="Nome do Candidato"
              value={newCandidateName}
              onChange={(e) => setNewCandidateName(e.target.value)}
              className="w-full p-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100"
              required
            />
            <input
              type="email"
              placeholder="Email do Candidato"
              value={newCandidateEmail}
              onChange={(e) => setNewCandidateEmail(e.target.value)}
              className="w-full p-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100"
              required
            />
            <select
              value={newCandidateStatus}
              onChange={(e) => setNewCandidateStatus(e.target.value)}
              className="w-full p-3 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100"
            >
              <option value="Em Análise">Em Análise</option>
              <option value="Entrevista">Entrevista</option>
              <option value="Finalista">Finalista</option>
              <option value="Contratado">Contratado</option>
              <option value="Rejeitado">Rejeitado</option>
            </select>
          </div>
          <button
            type="submit"
            className="w-full bg-blue-600 text-white p-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300 shadow-md"
          >
            Adicionar Candidato
          </button>
        </form>

        {/* Lista de candidatos */}
        <h2 className="text-3xl font-bold text-center text-blue-600 dark:text-blue-400 mt-8">
          Lista de Candidatos
        </h2>
        <div className="grid grid-cols-1 gap-4 mt-4">
          {candidates.length > 0 ? (
            candidates.map((candidate) => (
              <div key={candidate.id} className="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0">
                <div className="flex-grow">
                  <div className="text-xl font-semibold text-blue-600 dark:text-blue-400">{candidate.nome}</div>
                  <div className="text-sm text-gray-600 dark:text-gray-300">{candidate.email}</div>
                  <div className="text-sm font-medium mt-1">Status: {candidate.status}</div>
                </div>
                <div className="flex space-x-2">
                  <button
                    onClick={() => handleEdit(candidate)}
                    className="p-2 rounded-full bg-yellow-400 text-white hover:bg-yellow-500 transition duration-300"
                    aria-label="Editar"
                  >
                    <Edit2 size={20} />
                  </button>
                  <button
                    onClick={() => handleDelete(candidate)}
                    className="p-2 rounded-full bg-red-600 text-white hover:bg-red-700 transition duration-300"
                    aria-label="Excluir"
                  >
                    <Trash2 size={20} />
                  </button>
                </div>
              </div>
            ))
          ) : (
            <p className="text-center text-gray-500 dark:text-gray-400">Nenhum candidato encontrado.</p>
          )}
        </div>
      </div>
      
      {/* Modal de Edição */}
      {showEditModal && editingCandidate && (
        <div className="fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center p-4 z-50">
          <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-2xl w-full max-w-md space-y-6">
            <h3 className="text-2xl font-bold text-center text-blue-600 dark:text-blue-400">Editar Candidato</h3>
            <form onSubmit={handleUpdateCandidate} className="space-y-4">
              <div>
                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300">Nome</label>
                <input
                  type="text"
                  value={editingCandidate.nome}
                  onChange={(e) => setEditingCandidate({ ...editingCandidate, nome: e.target.value })}
                  className="w-full p-3 mt-1 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 dark:bg-gray-900"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input
                  type="email"
                  value={editingCandidate.email}
                  onChange={(e) => setEditingCandidate({ ...editingCandidate, email: e.target.value })}
                  className="w-full p-3 mt-1 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 dark:bg-gray-900"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                <select
                  value={editingCandidate.status}
                  onChange={(e) => setEditingCandidate({ ...editingCandidate, status: e.target.value })}
                  className="w-full p-3 mt-1 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 dark:bg-gray-900"
                >
                  <option value="Em Análise">Em Análise</option>
                  <option value="Entrevista">Entrevista</option>
                  <option value="Finalista">Finalista</option>
                  <option value="Contratado">Contratado</option>
                  <option value="Rejeitado">Rejeitado</option>
                </select>
              </div>
              <div className="flex justify-end space-x-3 mt-6">
                <button
                  type="button"
                  onClick={() => setShowEditModal(false)}
                  className="p-3 rounded-lg font-semibold bg-gray-300 text-gray-800 hover:bg-gray-400 transition duration-300"
                >
                  Cancelar
                </button>
                <button
                  type="submit"
                  className="p-3 rounded-lg font-semibold bg-blue-600 text-white hover:bg-blue-700 transition duration-300"
                >
                  Salvar
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
      
      {/* Modal de Exclusão */}
      {showDeleteModal && deletingCandidate && (
        <div className="fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center p-4 z-50">
          <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-2xl w-full max-w-md space-y-6">
            <h3 className="text-2xl font-bold text-center text-red-600 dark:text-red-400">Confirmar Exclusão</h3>
            <p className="text-center text-gray-700 dark:text-gray-300">
              Você tem certeza que deseja excluir o candidato <span className="font-bold">{deletingCandidate.nome}</span>?
              Esta ação não pode ser desfeita.
            </p>
            <div className="flex justify-center space-x-3 mt-6">
              <button
                type="button"
                onClick={() => setShowDeleteModal(false)}
                className="p-3 rounded-lg font-semibold bg-gray-300 text-gray-800 hover:bg-gray-400 transition duration-300"
              >
                Cancelar
              </button>
              <button
                type="button"
                onClick={handleConfirmDelete}
                className="p-3 rounded-lg font-semibold bg-red-600 text-white hover:bg-red-700 transition duration-300"
              >
                Excluir
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

